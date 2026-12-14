<?php

namespace Tests\Feature;

use App\Exceptions\GoogleDriveAuthorizationException;
use App\Livewire\Admin\ManageLaporan;
use App\Livewire\Admin\ManageUser;
use App\Models\Ticket;
use App\Models\TicketProgress;
use App\Models\User;
use App\Services\GoogleDriveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\UnableToWriteFile;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->actingAs($this->admin);
    }

    public function test_halaman_admin_dapat_dibuka(): void
    {
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('manage-user'))->assertOk();
        $this->get(route('manage-laporan'))->assertOk();
    }

    public function test_tambah_admin_baru_dengan_password_terenkripsi(): void
    {
        Livewire::test(ManageUser::class)
            ->call('create')
            ->set('nama', 'Admin Baru')
            ->set('email', 'Baru@Contoh.com')
            ->set('nomor_hp', '0812-3456-7890')
            ->set('password', 'rahasia123')
            ->call('save')
            ->assertHasNoErrors();

        $user = User::where('email', 'baru@contoh.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('081234567890', $user->nomor_hp);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_tambah_admin_ditolak_jika_email_sudah_dipakai(): void
    {
        Livewire::test(ManageUser::class)
            ->call('create')
            ->set('nama', 'Duplikat')
            ->set('email', $this->admin->email)
            ->set('nomor_hp', '081200000000')
            ->set('password', 'rahasia123')
            ->call('save')
            ->assertHasErrors(['email' => 'unique']);
    }

    public function test_edit_admin(): void
    {
        $user = User::factory()->create(['nomor_hp' => '081111111111']);

        Livewire::test(ManageUser::class)
            ->call('edit', $user->id)
            ->set('nama', 'Nama Diubah')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Nama Diubah', $user->fresh()->nama);
    }

    public function test_hapus_admin_lain(): void
    {
        $user = User::factory()->create();

        Livewire::test(ManageUser::class)->call('delete', $user->id);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akunnya_sendiri(): void
    {
        Livewire::test(ManageUser::class)->call('delete', $this->admin->id);

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    private function buatTiket(): Ticket
    {
        return Ticket::create([
            'ticket_code' => 'WBS-2026-ABCDE',
            'klasifikasi' => 'Pengaduan',
            'judul_laporan' => 'Uji',
            'nama_pelapor' => 'Anonim',
            'jenis_pengaduan' => 'korupsi',
            'uraian' => 'Uji',
            'nama_terlapor' => 'Pegawai B',
            'tanggal_kejadian' => now()->toDateString(),
        ]);
    }

    public function test_ubah_status_laporan_dengan_catatan(): void
    {
        $ticket = $this->buatTiket();

        Livewire::test(ManageLaporan::class)
            ->call('openStatusModal', $ticket->id, 'diverifikasi')
            ->set('catatanAdmin', 'Laporan sudah diverifikasi.')
            ->call('saveStatusProgress')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'diverifikasi']);
        $this->assertDatabaseHas('ticket_progress', [
            'id_ticket' => $ticket->id,
            'id_user' => $this->admin->id,
            'status' => 'diverifikasi',
        ]);
    }

    public function test_admin_dapat_menambahkan_lampiran_opsional_ke_catatan_status(): void
    {
        Storage::fake('google');
        $ticket = $this->buatTiket();
        $file = UploadedFile::fake()->createWithContent(
            'bukti.pdf',
            "%PDF-1.4\n".str_repeat('bukti ', 20),
        );

        Livewire::test(ManageLaporan::class)
            ->call('openStatusModal', $ticket->id, 'diverifikasi')
            ->set('catatanAdmin', 'Laporan sudah diverifikasi.')
            ->set('buktiAdmin', [$file])
            ->call('saveStatusProgress')
            ->assertHasNoErrors();

        $progress = TicketProgress::where('id_ticket', $ticket->id)->firstOrFail();
        $this->assertCount(1, $progress->bukti_admin);
        $this->assertStringStartsWith($ticket->ticket_code.'/', $progress->bukti_admin[0]);
        Storage::disk('google')->assertExists($progress->bukti_admin[0]);
    }

    public function test_detail_laporan_admin_dapat_membuka_lampiran_pdf(): void
    {
        $ticket = $this->buatTiket();
        $filePath = $ticket->ticket_code.'/bukti.pdf';
        $ticket->update(['bukti_laporan' => [$filePath]]);

        Livewire::test(ManageLaporan::class)
            ->call('showDetail', $ticket->id)
            ->assertSee('bukti.pdf')
            ->assertSee('iframe :src="attachments[currentIndex].url"', false);
    }

    public function test_detail_laporan_admin_menampilkan_pratinjau_gambar_dan_navigasi_lampiran(): void
    {
        $ticket = $this->buatTiket();
        $ticket->update([
            'bukti_laporan' => [
                $ticket->ticket_code.'/bukti-saksi.jpg',
                $ticket->ticket_code.'/foto-lokasi.png',
            ],
        ]);

        Livewire::test(ManageLaporan::class)
            ->call('showDetail', $ticket->id)
            ->assertSee('src="'.route('lacak.lampiran', [
                'ticketCode' => $ticket->ticket_code,
                'fileIndex' => 0,
            ]).'"', false)
            ->assertSee('src="'.route('lacak.lampiran', [
                'ticketCode' => $ticket->ticket_code,
                'fileIndex' => 1,
            ]).'"', false)
            ->assertSee('aria-label="Bukti sebelumnya"', false)
            ->assertSee('aria-label="Bukti berikutnya"', false);
    }

    public function test_admin_tidak_dapat_menyimpan_status_jika_lampiran_gagal_diunggah(): void
    {
        $ticket = $this->buatTiket();
        $this->mock(GoogleDriveService::class)
            ->shouldReceive('uploadMultipleFiles')
            ->once()
            ->andThrow(UnableToWriteFile::atLocation('ticket/bukti.pdf', 'Upload failed.'));

        Livewire::test(ManageLaporan::class)
            ->call('openStatusModal', $ticket->id, 'diverifikasi')
            ->set('catatanAdmin', 'Laporan sudah diverifikasi.')
            ->set('buktiAdmin', [UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n".str_repeat('x', 30))])
            ->call('saveStatusProgress')
            ->assertHasErrors('buktiAdmin');

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'diterima']);
        $this->assertDatabaseMissing('ticket_progress', ['id_ticket' => $ticket->id]);
    }

    public function test_admin_sees_reauthorization_instructions_when_attachment_upload_is_rejected(): void
    {
        $ticket = $this->buatTiket();
        $this->mock(GoogleDriveService::class)
            ->shouldReceive('uploadMultipleFiles')
            ->once()
            ->andThrow(new GoogleDriveAuthorizationException(config('wbs.google_drive.reauthorization_required')));

        Livewire::test(ManageLaporan::class)
            ->call('openStatusModal', $ticket->id, 'diverifikasi')
            ->set('catatanAdmin', 'Laporan sudah diverifikasi.')
            ->set('buktiAdmin', [
                UploadedFile::fake()->createWithContent('bukti.pdf', "%PDF-1.4\n".str_repeat('x', 30)),
            ])
            ->call('saveStatusProgress')
            ->assertHasErrors('buktiAdmin')
            ->assertSee(config('wbs.google_drive.reauthorization_required'));

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'diterima']);
        $this->assertDatabaseMissing('ticket_progress', ['id_ticket' => $ticket->id]);
    }

    public function test_lampiran_admin_dibatasi_ukuran_lima_mb(): void
    {
        $ticket = $this->buatTiket();

        Livewire::test(ManageLaporan::class)
            ->call('openStatusModal', $ticket->id, 'diverifikasi')
            ->set('catatanAdmin', 'Laporan sudah diverifikasi.')
            ->set('buktiAdmin', [UploadedFile::fake()->create('besar.pdf', 5121, 'application/pdf')])
            ->call('saveStatusProgress')
            ->assertHasErrors(['buktiAdmin.0' => 'max']);

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'diterima']);
    }

    public function test_lampiran_admin_menolak_tipe_file_yang_tidak_didukung(): void
    {
        $ticket = $this->buatTiket();

        Livewire::test(ManageLaporan::class)
            ->call('openStatusModal', $ticket->id, 'diverifikasi')
            ->set('catatanAdmin', 'Laporan sudah diverifikasi.')
            ->set('buktiAdmin', [UploadedFile::fake()->create('skrip.exe', 10, 'application/x-msdownload')])
            ->call('saveStatusProgress')
            ->assertHasErrors(['buktiAdmin.0' => 'mimes']);

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'diterima']);
    }

    public function test_status_laporan_di_luar_pilihan_ditolak(): void
    {
        $ticket = $this->buatTiket();

        Livewire::test(ManageLaporan::class)
            ->call('openStatusModal', $ticket->id, 'diverifikasi')
            ->set('newStatus', 'dihapus')
            ->set('catatanAdmin', 'Catatan')
            ->call('saveStatusProgress')
            ->assertHasErrors(['newStatus']);

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'diterima']);
    }
}
