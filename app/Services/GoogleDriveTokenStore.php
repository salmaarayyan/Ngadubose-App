<?php

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;

class GoogleDriveTokenStore
{
    public function storeRefreshToken(string $refreshToken, ?string $envPath = null): void
    {
        if ($refreshToken === '' || str_contains($refreshToken, "\n") || str_contains($refreshToken, "\r")) {
            throw new InvalidArgumentException('The Google Drive refresh token is invalid.');
        }

        $envPath ??= app()->environmentFilePath();
        $contents = @file_get_contents($envPath);

        if ($contents === false) {
            throw new RuntimeException('Unable to read the application environment file.');
        }

        $key = 'GOOGLE_DRIVE_REFRESH_TOKEN';
        $line = $key.'='.$this->quoteEnvironmentValue($refreshToken);
        $pattern = '/^[ \t]*'.preg_quote($key, '/').'[ \t]*=.*$/m';

        if (preg_match($pattern, $contents) === 1) {
            $updatedContents = preg_replace_callback(
                $pattern,
                static fn (): string => $line,
                $contents,
                1,
                $replacements,
            );

            if ($updatedContents === null || $replacements !== 1) {
                throw new RuntimeException('Unable to update the application environment file.');
            }
        } else {
            $updatedContents = rtrim($contents, "\r\n").PHP_EOL.$line.PHP_EOL;
        }

        if (@file_put_contents($envPath, $updatedContents, LOCK_EX) === false) {
            throw new RuntimeException('Unable to save the Google Drive refresh token.');
        }
    }

    private function quoteEnvironmentValue(string $value): string
    {
        return '"'.str_replace(
            ['\\', '"', '$'],
            ['\\\\', '\\"', '\\$'],
            $value,
        ).'"';
    }
}
