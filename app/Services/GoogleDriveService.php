<?php

namespace App\Services;

use App\Exceptions\GoogleDriveAuthorizationException;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Klytron\GoogleDriveFilesystem\GoogleDriveAuth;
use League\Flysystem\FilesystemException;
use League\Flysystem\UnableToWriteFile;
use Throwable;

class GoogleDriveService
{
    /**
     * Mengunggah file ke Google Drive.
     *
     * @param  string  $folderName  Nama subfolder tujuan di Google Drive (opsional)
     * @return string Path file setelah berhasil diunggah
     */
    public function uploadFile(UploadedFile $file, string $folderName = 'lampiran_laporan'): string
    {
        if (! $file->isValid()) {
            throw new InvalidArgumentException('The uploaded file is invalid.');
        }

        $extension = $file->guessExtension();

        if ($extension === null) {
            throw new InvalidArgumentException('The uploaded file has no valid extension.');
        }

        $originalName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'lampiran';
        $fileName = Str::uuid().'_'.$originalName.'.'.$extension;
        $filePath = trim($folderName, '/').'/'.$fileName;
        $stored = $this->runDriveOperation(
            fn (): bool => $this->disk()->put($filePath, $file->getContent()),
        );

        if (! $stored) {
            throw UnableToWriteFile::atLocation($filePath, 'Google Drive did not confirm the upload.');
        }

        return $filePath;
    }

    /**
     * Mengunggah banyak file ke Google Drive secara sekaligus.
     *
     * @param  list<UploadedFile>|UploadedFile  $files  Daftar file dari request
     * @param  string  $folderName  Nama subfolder tujuan di Google Drive
     * @return list<string> Path file yang berhasil diunggah
     */
    public function uploadMultipleFiles(array|UploadedFile $files, string $folderName = 'lampiran_laporan'): array
    {
        if ($files instanceof UploadedFile) {
            $files = [$files];
        }

        $uploadedPaths = [];

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                throw new InvalidArgumentException('Every upload must be an uploaded file.');
            }

            $uploadedPaths[] = $this->uploadFile($file, $folderName);
        }

        return $uploadedPaths;
    }

    public function readStream(string $filePath): mixed
    {
        return $this->runDriveOperation(
            fn (): mixed => $this->disk()->readStream($filePath),
        );
    }

    public function checkConnection(): void
    {
        $diskConfig = config('filesystems.disks.google');

        if (! is_array($diskConfig)) {
            throw new InvalidArgumentException('The Google Drive disk is not configured.');
        }

        $this->runDriveOperation(
            static fn (): array => GoogleDriveAuth::assertCredentials($diskConfig),
        );
    }

    /**
     * Menghapus file dari Google Drive berdasarkan path/ID.
     */
    public function deleteFile(string $filePath): bool
    {
        try {
            return $this->runDriveOperation(
                fn (): bool => $this->disk()->delete($filePath),
            );
        } catch (GoogleDriveAuthorizationException $exception) {
            throw $exception;
        } catch (FilesystemException $exception) {
            Log::error('Google Drive file deletion failed.', [
                'path' => $filePath,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    private function disk(): FilesystemAdapter
    {
        return Storage::disk('google');
    }

    private function runDriveOperation(callable $operation): mixed
    {
        try {
            return $operation();
        } catch (Throwable $exception) {
            if ($this->isRefreshTokenRejected($exception)) {
                Log::warning('Google Drive refresh token was rejected; reauthorization is required.', [
                    'exception' => $exception::class,
                ]);

                throw new GoogleDriveAuthorizationException(
                    config('wbs.google_drive.reauthorization_required'),
                    0,
                    $exception,
                );
            }

            throw $exception;
        }
    }

    private function isRefreshTokenRejected(Throwable $exception): bool
    {
        while ($exception !== null) {
            $message = strtolower($exception->getMessage());

            if (
                str_contains($message, 'invalid_grant') ||
                str_contains($message, 'invalid_client') ||
                str_contains($message, 'refresh token rejected') ||
                str_contains($message, 'expired or revoked') ||
                str_contains($message, 'refresh_token is required') ||
                str_contains($message, 'either access_token or refresh_token is required')
            ) {
                return true;
            }

            $exception = $exception->getPrevious();
        }

        return false;
    }
}
