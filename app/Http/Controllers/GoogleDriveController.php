<?php

namespace App\Http\Controllers;

use App\Exceptions\GoogleDriveAuthorizationException;
use App\Services\GoogleDriveService;
use App\Services\GoogleDriveTokenStore;
use Google\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use InvalidArgumentException;
use League\Flysystem\FilesystemException;
use RuntimeException;

class GoogleDriveController extends Controller
{
    public function status(GoogleDriveService $googleDriveService): View
    {
        $status = 'connected';
        $message = config('wbs.admin.google_drive.connected_message');

        try {
            $googleDriveService->checkConnection();
        } catch (GoogleDriveAuthorizationException $exception) {
            $status = 'disconnected';
            $message = $exception->getMessage();
        } catch (InvalidArgumentException $exception) {
            $status = 'disconnected';
            $message = config('wbs.google_drive.auth.config_incomplete');
        } catch (FilesystemException|RuntimeException $exception) {
            Log::warning('Google Drive connection check failed.', [
                'exception' => $exception::class,
            ]);

            $status = 'unknown';
            $message = config('wbs.admin.google_drive.check_failed');
        }

        return view('google-drive.status', compact('status', 'message'));
    }

    public function redirectToGoogle(Request $request)
    {
        abort_unless(app()->environment('local'), 403);
        abort_if(
            blank(config('services.google_drive.client_id')) ||
            blank(config('services.google_drive.client_secret')),
            503,
            config('wbs.google_drive.auth.credentials_missing'),
        );

        $client = $this->createGoogleClient();

        $state = Str::random(40);

        $request->session()->put('google_drive_oauth_state', $state);

        $client->setState($state);

        $client->setScopes([
            'https://www.googleapis.com/auth/drive.file',
        ]);

        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return redirect()->away($client->createAuthUrl());
    }

    public function callback(Request $request, GoogleDriveTokenStore $tokenStore)
    {
        abort_unless(app()->environment('local'), 403);

        if ($request->filled('error')) {
            return response()->view('google-drive.token', [
                'success' => false,
                'message' => config('wbs.google_drive.auth.cancelled_message'),
            ], 400);
        }

        if (! $request->filled('code')) {
            return response()->view('google-drive.token', [
                'success' => false,
                'message' => config('wbs.google_drive.auth.code_missing'),
            ], 400);
        }

        $expectedState = $request->session()->pull(
            'google_drive_oauth_state'
        );

        if (
            ! $expectedState ||
            ! $request->filled('state') ||
            ! hash_equals($expectedState, $request->input('state'))
        ) {
            return response()->view('google-drive.token', [
                'success' => false,
                'message' => config('wbs.google_drive.auth.state_error'),
            ], 400);
        }

        $client = $this->createGoogleClient();

        try {
            $token = $client->fetchAccessTokenWithAuthCode(
                $request->input('code')
            );

            if (isset($token['error'])) {
                Log::error('Google Drive OAuth gagal', [
                    'error' => $token['error'],
                    'description' => $token['error_description'] ?? null,
                ]);

                return response()->view('google-drive.token', [
                    'success' => false,
                    'message' => config('wbs.google_drive.auth.failed_message'),
                ], 400);
            }

            if (empty($token['refresh_token'])) {
                return response()->view('google-drive.token', [
                    'success' => false,
                    'message' => config('wbs.google_drive.auth.refresh_missing'),
                ], 400);
            }

            $tokenStore->storeRefreshToken($token['refresh_token']);

            if (app()->configurationIsCached()) {
                Artisan::call('config:clear');
            }

            config([
                'filesystems.disks.google.refresh_token' => $token['refresh_token'],
                'services.google_drive.refresh_token' => $token['refresh_token'],
            ]);
            Storage::forgetDisk('google');

            return response()->view('google-drive.token', [
                'success' => true,
                'message' => config('wbs.google_drive.auth.connected_message'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal mendapatkan token Google Drive', [
                'exception' => $e::class,
            ]);

            return response()->view('google-drive.token', [
                'success' => false,
                'message' => config('wbs.google_drive.auth.failed_message'),
            ], 500);
        }
    }

    private function createGoogleClient(): Client
    {
        $client = new Client;

        $client->setClientId(
            config('services.google_drive.client_id')
        );

        $client->setClientSecret(
            config('services.google_drive.client_secret')
        );

        $client->setRedirectUri(
            config('services.google_drive.redirect_uri') ?: route('google-drive.callback')
        );

        return $client;
    }
}
