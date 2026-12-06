<?php

namespace App\Livewire\Admin;

use App\Enums\StatusLaporan;
use App\Exceptions\GoogleDriveAuthorizationException;
use App\Models\Ticket;
use App\Models\TicketProgress;
use App\Services\GoogleDriveService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use League\Flysystem\FilesystemException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ManageLaporan extends Component
{
    use WithFileUploads, WithPagination;

    public $search = '';

    public $statusFilter = '';

    public $jenisPengaduanFilter = '';

    public $yearFilter = '';

    public $isDetailOpen = false;

    public $selectedTicket = null;

    public $isStatusModalOpen = false;

    public $statusTicketId = null;

    public $newStatus = null;

    public $catatanAdmin = '';

    public array $buktiAdmin = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingJenisPengaduanFilter()
    {
        $this->resetPage();
    }

    public function updatingYearFilter()
    {
        $this->resetPage();
    }

    public function showDetail($ticketId)
    {
        $this->selectedTicket = Ticket::findOrFail($ticketId);
        $this->isDetailOpen = true;
    }

    public function closeDetail()
    {
        $this->isDetailOpen = false;
        $this->selectedTicket = null;
    }

    public function openStatusModal($ticketId, $status)
    {
        $this->statusTicketId = $ticketId;
        $this->newStatus = $status;
        $this->catatanAdmin = '';
        $this->buktiAdmin = [];
        $this->resetValidation();
        $this->isStatusModalOpen = true;
    }

    public function saveStatusProgress(GoogleDriveService $googleDriveService): void
    {
        $this->validate([
            'statusTicketId' => ['required', 'integer', 'exists:tickets,id'],
            'newStatus' => ['required', Rule::enum(StatusLaporan::class)],
            'catatanAdmin' => ['required', 'string', 'min:3', 'max:1000'],
            'buktiAdmin' => ['nullable', 'array', 'max:'.config('wbs.max_files')],
            'buktiAdmin.*' => [
                'file',
                'mimes:'.implode(',', config('wbs.allowed_upload_mimes')),
                'max:'.(config('wbs.max_file_mb') * 1024),
            ],
        ], [
            'newStatus.enum' => config('wbs.admin.reports.invalid_status'),
            'catatanAdmin.required' => config('wbs.admin.reports.note_required'),
            'catatanAdmin.min' => config('wbs.admin.reports.note_min'),
            'catatanAdmin.max' => config('wbs.admin.reports.note_max'),
            'buktiAdmin.max' => str_replace(
                ':count',
                (string) config('wbs.max_files'),
                config('wbs.admin.reports.attachment_max_error'),
            ),
            'buktiAdmin.*.mimes' => str_replace(
                ':formats',
                strtoupper(implode(', ', config('wbs.allowed_upload_mimes'))),
                config('wbs.admin.reports.attachment_type_error'),
            ),
            'buktiAdmin.*.max' => str_replace(
                ':size',
                (string) config('wbs.max_file_mb'),
                config('wbs.admin.reports.attachment_size_error'),
            ),
        ]);

        $ticket = Ticket::findOrFail($this->statusTicketId);
        $uploadedPaths = [];

        if ($this->buktiAdmin !== []) {
            try {
                $uploadedPaths = $googleDriveService->uploadMultipleFiles(
                    $this->buktiAdmin,
                    $ticket->ticket_code,
                );
            } catch (FilesystemException|InvalidArgumentException $exception) {
                Log::error('Admin progress attachment upload failed.', [
                    'ticket_id' => $ticket->id,
                    'error' => $exception->getMessage(),
                ]);

                $this->addError('buktiAdmin', config('wbs.admin.reports.attachment_upload_error'));

                return;
            } catch (GoogleDriveAuthorizationException $exception) {
                $this->addError('buktiAdmin', $exception->getMessage());

                return;
            }
        }

        DB::transaction(function () use ($ticket, $uploadedPaths): void {
            $ticket->update(['status' => $this->newStatus]);

            TicketProgress::create([
                'id_ticket' => $ticket->id,
                'id_user' => Auth::id(),
                'status' => $this->newStatus,
                'catatan_admin' => $this->catatanAdmin,
                'bukti_admin' => $uploadedPaths === [] ? null : $uploadedPaths,
            ]);
        });

        $this->isStatusModalOpen = false;
        $this->buktiAdmin = [];
        session()->flash('success', config('wbs.admin.reports.updated'));
    }

    public function render()
    {
        // 1. Query dasar untuk filter tahun & jenis pengaduan (berlaku untuk diagram/statistik)
        $baseQuery = Ticket::query()
            ->when($this->yearFilter, function ($query) {
                $query->whereYear('created_at', $this->yearFilter);
            })
            ->when($this->jenisPengaduanFilter, function ($query) {
                $query->where('jenis_pengaduan', $this->jenisPengaduanFilter);
            });

        // 2. Query untuk tabel (ditambah pencarian dan status)
        $tickets = (clone $baseQuery)
            ->when($this->search, function ($query) {
                $query->where('ticket_code', 'like', '%'.$this->search.'%')
                    ->orWhere('judul_laporan', 'like', '%'.$this->search.'%')
                    ->orWhere('nama_pelapor', 'like', '%'.$this->search.'%');
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        // 3. Hitung data untuk Diagram Status Penanganan (Proporsi Status)
        $statusCounts = [
            'Diterima' => (clone $baseQuery)->where('status', 'Diterima')->count(),
            'Diverifikasi' => (clone $baseQuery)->where('status', 'Diverifikasi')->count(),
            'Diproses' => (clone $baseQuery)->where('status', 'Diproses')->count(),
            'Selesai' => (clone $baseQuery)->where('status', 'Selesai')->count(),
        ];

        // 4. Hitung data untuk Diagram Kategori Pelanggaran (Jumlah Kategori)
        $kategoriCounts = [
            'gratifikasi' => (clone $baseQuery)->where('jenis_pengaduan', 'gratifikasi')->count(),
            'benturan_kepentingan' => (clone $baseQuery)->where('jenis_pengaduan', 'benturan_kepentingan')->count(),
            'korupsi' => (clone $baseQuery)->where('jenis_pengaduan', 'korupsi')->count(),
            'pelanggaran_aturan' => (clone $baseQuery)->where('jenis_pengaduan', 'pelanggaran_aturan')->count(),
            'lainnya' => (clone $baseQuery)->where('jenis_pengaduan', 'lainnya')->count(),
        ];

        // Ambil daftar tahun unik untuk opsi select filter
        $availableYears = Ticket::selectRaw('SUBSTRING(created_at, 1, 4) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('livewire.admin.manage-laporan', [
            'tickets' => $tickets,
            'availableYears' => $availableYears,
            'statusCounts' => $statusCounts,       // Kirim data status ke view
            'kategoriCounts' => $kategoriCounts,   // Kirim data kategori ke view
        ])->layout('layouts.admin');
    }
}
