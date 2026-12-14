<?php

namespace Tests\Feature;

use App\Exceptions\GoogleDriveAuthorizationException;
use App\Models\Ticket;
use App\Models\TicketProgress;
use App\Models\User;
use App\Services\GoogleDriveService;
use App\Services\GoogleDriveTokenStore;
use Dotenv\Dotenv;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class GoogleDriveAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_refresh_token_is_saved_and_replaces_the_existing_environment_value(): void
    {
        $envPath = tempnam(sys_get_temp_dir(), 'wbs-env-');
        $this->assertNotFalse($envPath);
        file_put_contents($envPath, "APP_ENV=local\nGOOGLE_DRIVE_REFRESH_TOKEN=old-token\n");

        try {
            app(GoogleDriveTokenStore::class)->storeRefreshToken('rotated/token$secret', $envPath);

            $environment = Dotenv::parse(file_get_contents($envPath));

            $this->assertSame('rotated/token$secret', $environment['GOOGLE_DRIVE_REFRESH_TOKEN']);
            $this->assertSame('local', $environment['APP_ENV']);
        } finally {
            unlink($envPath);
        }
    }

    public function test_refresh_token_is_added_when_environment_key_is_missing(): void
    {
        $envPath = tempnam(sys_get_temp_dir(), 'wbs-env-');
        $this->assertNotFalse($envPath);
        file_put_contents($envPath, "APP_ENV=local\n");

        try {
            app(GoogleDriveTokenStore::class)->storeRefreshToken('new-token', $envPath);

            $environment = Dotenv::parse(file_get_contents($envPath));

            $this->assertSame('new-token', $environment['GOOGLE_DRIVE_REFRESH_TOKEN']);
        } finally {
            unlink($envPath);
        }
    }

    public function test_rejected_google_refresh_token_raises_an_actionable_exception(): void
    {
        $refreshError = new RuntimeException('Token endpoint returned error: invalid_grant');
        $providerError = new RuntimeException('Failed to authenticate with Google Drive.', 0, $refreshError);

        Storage::shouldReceive('disk')
            ->once()
            ->with('google')
            ->andThrow($providerError);

        try {
            app(GoogleDriveService::class)->readStream('ticket/evidence.pdf');
            $this->fail('A rejected Google refresh token should be translated to an actionable exception.');
        } catch (GoogleDriveAuthorizationException $exception) {
            $this->assertSame(config('wbs.google_drive.reauthorization_required'), $exception->getMessage());
        }
    }

    public function test_adapter_refresh_token_rejection_is_recognized_from_its_wrapped_error(): void
    {
        $refreshError = new RuntimeException(
            'Google Drive auth failed: refresh token rejected. Rotate GOOGLE_DRIVE_REFRESH_TOKEN, then clear config/cache. Original error: Token endpoint returned error: Bad Request',
        );
        $providerError = new RuntimeException(
            'Failed to authenticate with Google Drive: '.$refreshError->getMessage(),
            0,
            $refreshError,
        );

        Storage::shouldReceive('disk')
            ->once()
            ->with('google')
            ->andThrow($providerError);

        try {
            app(GoogleDriveService::class)->readStream('ticket/evidence.pdf');
            $this->fail('A wrapped refresh-token rejection should be translated to an actionable exception.');
        } catch (GoogleDriveAuthorizationException $exception) {
            $this->assertSame(config('wbs.google_drive.reauthorization_required'), $exception->getMessage());
        }
    }

    public function test_admin_is_redirected_to_reauthorization_instructions_when_drive_auth_fails(): void
    {
        $admin = User::factory()->create();
        $ticket = $this->createTicketWithProgress();
        $this->actingAs($admin);

        $this->mock(GoogleDriveService::class)
            ->shouldReceive('readStream')
            ->once()
            ->andThrow(new GoogleDriveAuthorizationException(config('wbs.google_drive.reauthorization_required')));

        $this->get(route('lacak.lampiran', [
            'ticketCode' => $ticket->ticket_code,
            'fileIndex' => 0,
            'progress_id' => $ticket->ticketProgress->first()->id,
        ]))
            ->assertRedirect(route('manage-laporan'))
            ->assertSessionHas('error', config('wbs.google_drive.reauthorization_required'));
    }

    public function test_admin_can_view_google_drive_status_when_credentials_are_valid(): void
    {
        $this->actingAs(User::factory()->create());
        $this->mock(GoogleDriveService::class)
            ->shouldReceive('checkConnection')
            ->once();

        $this->get(route('admin.google-drive'))
            ->assertOk()
            ->assertSee(config('wbs.admin.google_drive.connected'))
            ->assertSee(config('wbs.admin.google_drive.check_again'));
    }

    public function test_admin_sees_disconnected_status_when_google_rejects_credentials(): void
    {
        $this->actingAs(User::factory()->create());
        $this->mock(GoogleDriveService::class)
            ->shouldReceive('checkConnection')
            ->once()
            ->andThrow(new GoogleDriveAuthorizationException(config('wbs.google_drive.reauthorization_required')));

        $this->get(route('admin.google-drive'))
            ->assertOk()
            ->assertSee(config('wbs.admin.google_drive.disconnected'))
            ->assertSee(config('wbs.google_drive.reauthorization_required'));
    }

    public function test_admin_sees_unverified_status_when_google_drive_check_fails_temporarily(): void
    {
        $this->actingAs(User::factory()->create());
        $this->mock(GoogleDriveService::class)
            ->shouldReceive('checkConnection')
            ->once()
            ->andThrow(new RuntimeException('Temporary connection error.'));

        $this->get(route('admin.google-drive'))
            ->assertOk()
            ->assertSee(config('wbs.admin.google_drive.unknown'))
            ->assertSee(config('wbs.admin.google_drive.check_failed'));
    }

    public function test_google_drive_status_page_requires_admin_authentication(): void
    {
        $this->get(route('admin.google-drive'))
            ->assertRedirect(route('auth.login'));
    }

    public function test_public_attachment_request_returns_service_unavailable_if_drive_auth_fails(): void
    {
        $ticket = $this->createTicketWithProgress();

        $this->mock(GoogleDriveService::class)
            ->shouldReceive('readStream')
            ->once()
            ->andThrow(new GoogleDriveAuthorizationException(config('wbs.google_drive.reauthorization_required')));

        $this->get(route('lacak.lampiran', [
            'ticketCode' => $ticket->ticket_code,
            'fileIndex' => 0,
            'progress_id' => $ticket->ticketProgress->first()->id,
        ]))
            ->assertServiceUnavailable()
            ->assertSee(config('wbs.google_drive.public_unavailable'))
            ->assertDontSee(config('wbs.google_drive.reauthorization_required'));
    }

    public function test_google_drive_auth_command_points_to_the_local_only_flow(): void
    {
        $this->artisan('gdrive:auth')
            ->expectsOutput(config('wbs.google_drive.auth.local_only'))
            ->assertExitCode(1);
    }

    private function createTicketWithProgress(): Ticket
    {
        $ticket = Ticket::create([
            'ticket_code' => 'WBS-2026-AUTH1',
            'klasifikasi' => 'Pengaduan',
            'judul_laporan' => 'Laporan uji',
            'nama_pelapor' => 'Anonim',
            'jenis_pengaduan' => 'korupsi',
            'uraian' => 'Uraian uji',
            'nama_terlapor' => 'Pegawai A',
            'tanggal_kejadian' => now()->subDay()->toDateString(),
        ]);

        TicketProgress::create([
            'id_ticket' => $ticket->id,
            'status' => 'diverifikasi',
            'catatan_admin' => 'Lampiran.',
            'bukti_admin' => ['WBS-2026-AUTH1/bukti.pdf'],
        ]);

        return $ticket->load('ticketProgress');
    }
}
