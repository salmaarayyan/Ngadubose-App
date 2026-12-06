<div class="space-y-6">
    
    <div class="bg-white border border-slate-100 p-6 rounded-2xl shadow-sm flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
        <div>
            <h2 class="text-lg font-black text-slate-800">{{ config('wbs.admin.reports.title') }}</h2>
            <p class="mt-0.5 text-xs text-slate-400">{{ config('wbs.admin.reports.description') }}</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto flex-wrap">
            <select wire:model.live="statusFilter" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:ring-1 focus:ring-navy">
                <option value="">{{ config('wbs.admin.reports.all_statuses') }}</option>
                @foreach(\App\Enums\StatusLaporan::cases() as $status)
                    <option value="{{ $status->value }}">{{ $status->value }}</option>
                @endforeach
            </select>

            <select wire:model.live="jenisPengaduanFilter" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:ring-1 focus:ring-navy">
                <option value="">{{ config('wbs.admin.reports.all_types') }}</option>
                @foreach(\App\Enums\JenisPengaduan::cases() as $jenis)
                    <option value="{{ $jenis->value }}">{{ config('wbs.jenis.'.$jenis->value, $jenis->value) }}</option>
                @endforeach
            </select>

            <select wire:model.live="yearFilter" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:ring-1 focus:ring-navy">
                <option value="">{{ config('wbs.admin.reports.all_years') }}</option>
                @foreach($availableYears as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>

            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </span>
                <input type="text" wire:model.live.debounce.300ms="search" 
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-4 text-xs transition focus:bg-white focus:outline-none focus:ring-1 focus:ring-navy sm:w-48"
                       placeholder="{{ config('wbs.admin.reports.search_placeholder') }}">
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs px-4 py-3 rounded-xl flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-600 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
            <p>{{ session('error') }}</p>
            @if (app()->environment('local'))
                <a href="{{ route('google-drive.connect') }}" class="mt-2 inline-flex font-semibold underline">
                    {{ config('wbs.google_drive.connect') }}
                </a>
            @endif
        </div>
    @endif

    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">{{ config('wbs.admin.reports.ticket_code') }}</th>
                        <th class="px-6 py-4">{{ config('wbs.admin.reports.reporter') }}</th>
                        <th class="px-6 py-4">{{ config('wbs.admin.reports.title_classification') }}</th>
                        <th class="px-6 py-4">{{ config('wbs.admin.reports.type') }}</th>
                        <th class="px-6 py-4">{{ config('wbs.admin.reports.status') }}</th>
                        <th class="px-6 py-4 text-center">{{ config('wbs.admin.reports.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-navy">
                                {{ $ticket->ticket_code }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-700">{{ $ticket->nama_pelapor ?? config('wbs.admin.reports.anonymous') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-800 line-clamp-1">{{ $ticket->judul_laporan }}</div>
                                <div class="mt-0.5 text-[10px] text-slate-400">{{ $ticket->klasifikasi ?? config('wbs.admin.reports.not_available') }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 bg-slate-100 rounded-lg text-[10px] font-semibold text-slate-600 uppercase">
                                    {{ config('wbs.jenis.'.$ticket->jenis_pengaduan, $ticket->jenis_pengaduan ?? config('wbs.admin.reports.not_available')) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <select wire:change="openStatusModal({{ $ticket->id }}, $event.target.value)" 
                                        class="rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-700 focus:outline-none focus:ring-1 focus:ring-navy">
                                    @foreach(\App\Enums\StatusLaporan::cases() as $stEnum)
                                        <option value="{{ $stEnum->value }}" {{ $ticket->status === $stEnum->value ? 'selected' : '' }}>
                                            {{ $stEnum->value }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="showDetail({{ $ticket->id }})" class="cursor-pointer rounded-lg bg-blue/10 p-2 text-navy transition hover:bg-blue/20" title="{{ config('wbs.admin.reports.detail') }}" aria-label="{{ config('wbs.admin.reports.detail') }}">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                @if($search || $statusFilter || $jenisPengaduanFilter || $yearFilter)
                                    {{ config('wbs.admin.reports.search_empty') }}
                                @else
                                    {{ config('wbs.admin.reports.empty') }}
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $tickets->links('components.pagination') }}
        </div>
    </div>

    @if($isDetailOpen && $selectedTicket)
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                    <div>
                        <h3 class="text-sm font-black text-slate-800">{{ config('wbs.admin.reports.detail') }}: {{ $selectedTicket->ticket_code }}</h3>
                        <p class="text-[10px] text-slate-400">{{ str_replace(':date', $selectedTicket->created_at->translatedFormat('d F Y, H:i'), config('wbs.admin.reports.received_at')) }}</p>
                    </div>
                    <button wire:click="closeDetail" aria-label="{{ config('wbs.admin.reports.close') }}" class="cursor-pointer text-slate-400 hover:text-slate-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-6 space-y-4 overflow-y-auto text-xs text-slate-600 flex-1">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-50 p-3 rounded-xl">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">{{ config('wbs.admin.reports.reporter') }}</span>
                            <span class="font-bold text-slate-800">{{ $selectedTicket->nama_pelapor ?? config('wbs.admin.reports.anonymous') }}</span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-xl">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">{{ config('wbs.admin.reports.accused') }}</span>
                            <span class="font-bold text-slate-800">{{ $selectedTicket->nama_terlapor ?? config('wbs.admin.reports.not_available') }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-50 p-3 rounded-xl">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">{{ config('wbs.admin.reports.type') }}</span>
                            <span class="font-bold text-slate-800">{{ config('wbs.jenis.'.$selectedTicket->jenis_pengaduan, $selectedTicket->jenis_pengaduan ?? config('wbs.admin.reports.not_available')) }}</span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-xl">
                            <span class="block text-[10px] font-bold uppercase text-slate-400">{{ config('wbs.admin.reports.incident_date') }}</span>
                            <span class="font-bold text-slate-800">{{ $selectedTicket->tanggal_kejadian?->translatedFormat('d F Y') ?? config('wbs.admin.reports.not_available') }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase text-slate-400">{{ config('wbs.admin.reports.report_title') }}</span>
                        <div class="font-bold text-slate-800 bg-slate-50 p-3 rounded-xl">{{ $selectedTicket->judul_laporan }}</div>
                    </div>

                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase text-slate-400">{{ config('wbs.admin.reports.description_label') }}</span>
                        <div class="bg-slate-50 p-3 rounded-xl whitespace-pre-line leading-relaxed">{{ $selectedTicket->uraian }}</div>
                    </div>

                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase text-slate-400">{{ config('wbs.admin.reports.report_attachments') }}</span>
                        @if ($selectedTicket->bukti_laporan)
                            @php
                                $reportAttachments = collect($selectedTicket->bukti_laporan)
                                    ->map(function ($filePath, $fileIndex) use ($selectedTicket) {
                                        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                        $mimeType = config('wbs.upload_mime_types.'.$extension);

                                        return [
                                            'name' => basename($filePath),
                                            'url' => route('lacak.lampiran', [
                                                'ticketCode' => $selectedTicket->ticket_code,
                                                'fileIndex' => $fileIndex,
                                            ]),
                                            'isImage' => is_string($mimeType) && str_starts_with($mimeType, 'image/'),
                                        ];
                                    })
                                    ->values();
                            @endphp
                            <div
                                x-data="{
                                    attachments: @js($reportAttachments),
                                    viewerOpen: false,
                                    currentIndex: 0,
                                    touchStartX: 0,
                                    openViewer(index) {
                                        this.currentIndex = index;
                                        this.viewerOpen = true;
                                    },
                                    showPrevious() {
                                        this.currentIndex = (this.currentIndex - 1 + this.attachments.length) % this.attachments.length;
                                    },
                                    showNext() {
                                        this.currentIndex = (this.currentIndex + 1) % this.attachments.length;
                                    }
                                }"
                                @keydown.escape.window="viewerOpen = false"
                                @keydown.arrow-left.window="if (viewerOpen && attachments.length > 1) showPrevious()"
                                @keydown.arrow-right.window="if (viewerOpen && attachments.length > 1) showNext()"
                            >
                                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    @foreach ($reportAttachments as $fileIndex => $attachment)
                                        <li wire:key="report-attachment-{{ $selectedTicket->id }}-{{ $fileIndex }}">
                                            <button type="button" @click="openViewer({{ $fileIndex }})"
                                                    class="group w-full cursor-pointer overflow-hidden rounded-xl border border-slate-200 bg-white text-left transition hover:border-blue hover:shadow-sm">
                                                @if ($attachment['isImage'])
                                                    <img src="{{ $attachment['url'] }}" alt="{{ $attachment['name'] }}"
                                                         class="aspect-[4/3] w-full object-cover transition group-hover:opacity-90">
                                                @else
                                                    <span class="flex aspect-[4/3] w-full flex-col items-center justify-center gap-2 bg-mist text-navy">
                                                        <i class="fas fa-file-pdf text-3xl" aria-hidden="true"></i>
                                                        <span class="text-[10px] font-bold uppercase">PDF</span>
                                                    </span>
                                                @endif
                                                <span class="block truncate px-3 py-2 text-[10px] font-semibold text-slate-700">{{ $attachment['name'] }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>

                                <div x-show="viewerOpen" @click.self="viewerOpen = false"
                                     @touchstart.passive="touchStartX = $event.changedTouches[0].screenX"
                                     @touchend.passive="
                                        const distance = touchStartX - $event.changedTouches[0].screenX;
                                        if (attachments.length > 1 && Math.abs(distance) > 40) {
                                            distance > 0 ? showNext() : showPrevious();
                                        }
                                     "
                                     class="fixed inset-0 z-[60] flex items-center justify-center bg-black/80 p-4"
                                     style="display: none;"
                                     role="presentation">
                                    <div class="relative flex h-[85vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl bg-slate-950 shadow-2xl"
                                         role="dialog" aria-modal="true" aria-label="{{ config('wbs.admin.reports.report_attachments') }}">
                                        <div class="flex shrink-0 items-center justify-between gap-4 border-b border-white/10 px-4 py-3 text-white sm:px-6">
                                            <span class="min-w-0 truncate text-xs font-semibold" x-text="attachments[currentIndex].name"></span>
                                            <div class="flex shrink-0 items-center gap-4">
                                                <span class="text-[10px] text-white/70" x-text="`${currentIndex + 1} / ${attachments.length}`"></span>
                                                <button type="button" @click="viewerOpen = false"
                                                        aria-label="{{ config('wbs.admin.reports.close') }}"
                                                        class="cursor-pointer text-white/70 transition hover:text-white">
                                                    <i class="fas fa-times" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex min-h-0 flex-1 items-center justify-center p-3 sm:p-6">
                                            <template x-if="attachments[currentIndex].isImage">
                                                <img :src="attachments[currentIndex].url" :alt="attachments[currentIndex].name"
                                                     class="max-h-full max-w-full object-contain">
                                            </template>
                                            <template x-if="!attachments[currentIndex].isImage">
                                                <iframe :src="attachments[currentIndex].url" :title="attachments[currentIndex].name"
                                                        class="h-full w-full rounded-lg bg-white"></iframe>
                                            </template>
                                        </div>

                                        <template x-if="attachments.length > 1">
                                            <div>
                                                <button type="button" @click="showPrevious()"
                                                        aria-label="Bukti sebelumnya"
                                                        class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-black/60 text-white transition hover:bg-black/80 sm:left-5">
                                                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                                                </button>
                                                <button type="button" @click="showNext()"
                                                        aria-label="Bukti berikutnya"
                                                        class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-black/60 text-white transition hover:bg-black/80 sm:right-5">
                                                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="rounded-xl bg-mist p-3 text-slate-400">{{ config('wbs.admin.reports.no_attachments') }}</div>
                        @endif
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end shrink-0">
                    <button type="button" wire:click="closeDetail" class="cursor-pointer rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-200">
                        {{ config('wbs.admin.reports.close') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if($isStatusModalOpen)
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-sm font-black text-slate-800">{{ config('wbs.admin.reports.status_modal_title') }}</h3>
                    <button wire:click="$set('isStatusModalOpen', false)" aria-label="{{ config('wbs.admin.reports.close') }}" class="cursor-pointer text-slate-400 hover:text-slate-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <p class="text-xs text-slate-500">
                        {{ str_replace(':status', $newStatus, config('wbs.admin.reports.status_prompt')) }}
                    </p>
                    <div>
                        <label for="catatanAdmin" class="mb-1 block text-[10px] font-bold uppercase text-slate-500">{{ config('wbs.admin.reports.note_label') }}</label>
                        <textarea id="catatanAdmin" wire:model="catatanAdmin" rows="4" maxlength="1000" class="w-full rounded-xl border border-slate-200 bg-white p-3 text-xs focus:border-blue focus:outline-none focus:ring-1 focus:ring-blue/30" placeholder="{{ config('wbs.admin.reports.note_placeholder') }}"></textarea>
                        @error('catatanAdmin') <span class="mt-1 block text-[10px] text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="buktiAdmin" class="mb-1 block text-[10px] font-bold uppercase text-slate-500">{{ config('wbs.admin.reports.attachment_label') }}</label>
                        <input id="buktiAdmin" type="file" wire:model="buktiAdmin" multiple
                               accept=".{{ implode(',.', config('wbs.allowed_upload_mimes')) }}"
                               class="block w-full rounded-xl border border-slate-200 bg-white p-3 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-mist file:px-3 file:py-2 file:text-xs file:font-semibold file:text-navy">
                        <p class="mt-1 text-[10px] text-slate-500">{{ str_replace([':count', ':formats', ':size'], [config('wbs.max_files'), strtoupper(implode(', ', config('wbs.allowed_upload_mimes'))), config('wbs.max_file_mb')], config('wbs.admin.reports.attachment_help')) }}</p>
                        <span wire:loading wire:target="buktiAdmin" class="mt-1 block text-[10px] font-semibold text-blue">{{ config('wbs.admin.reports.uploading') }}</span>
                        @error('buktiAdmin')
                            <span class="mt-1 block text-[10px] text-red-600">{{ $message }}</span>
                            @if ($message === config('wbs.google_drive.reauthorization_required') && app()->environment('local'))
                                <a href="{{ route('google-drive.connect') }}" class="mt-1 inline-flex text-[10px] font-semibold text-navy underline">
                                    {{ config('wbs.google_drive.connect') }}
                                </a>
                            @endif
                        @enderror
                        @foreach ($buktiAdmin as $fileIndex => $file)
                            @error('buktiAdmin.'.$fileIndex)
                                <span class="mt-1 block text-[10px] text-red-600">{{ $message }}</span>
                            @enderror
                            <p wire:key="selected-admin-evidence-{{ $fileIndex }}" class="mt-1 truncate text-[10px] text-slate-500">{{ $file->getClientOriginalName() }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-2">
                    <button type="button" wire:click="$set('isStatusModalOpen', false)" class="cursor-pointer rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700">{{ config('wbs.admin.reports.cancel') }}</button>
                    <button type="button" wire:click="saveStatusProgress" wire:loading.attr="disabled" wire:target="saveStatusProgress,buktiAdmin" class="cursor-pointer rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white transition hover:bg-navy-deep disabled:opacity-60">{{ config('wbs.admin.reports.save') }}</button>
                </div>
            </div>
        </div>
    @endif

</div>