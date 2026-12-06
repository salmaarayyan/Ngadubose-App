@extends('layouts.public')
@section('title', config('wbs.tracking.title'))
@section('content')
<div class="mx-auto max-w-5xl px-6 py-12">
    <h1 class="text-3xl font-extrabold text-navy">{{ config('wbs.tracking.title') }}</h1>
    <form method="GET" action="{{ route('lacak.status') }}" class="mt-6 flex flex-col gap-2 sm:flex-row">
        <label for="kode_tiket" class="sr-only">{{ config('wbs.tracking.ticket_code') }}</label>
        <input id="kode_tiket" name="kode_tiket" value="{{ $ticketCode ?? '' }}" required autocomplete="off" maxlength="30"
               placeholder="Contoh: {{ config('wbs.ticket_example') }}" class="input font-mono">
        <button class="btn-primary sm:w-auto">{{ config('wbs.tracking.search') }}</button>
    </form>

    @isset($error)
        <p role="alert" class="mt-4 rounded-lg border-l-4 border-red-600 bg-red-50 p-4 text-sm text-red-800">
            {{ $error }} <a href="{{ route('laporan.form') }}" class="font-semibold underline">{{ config('wbs.tracking.new_report') }}</a>
        </p>
    @endisset

    @isset($ticket)
        @php
            $keys = array_keys(config('wbs.steps'));
            $progressEntries = $ticket->ticketProgress;
            $currentStatus = ucfirst($progressEntries->first()?->status ?? ($ticket->status ?? strtolower($keys[0])));
            $now = array_search($currentStatus, $keys, true);
            $now = $now === false ? 0 : $now;
        @endphp
        <p class="mt-10 text-sm text-slate-600">Kode tiket <span class="rounded bg-white px-2 py-0.5 font-mono font-bold text-navy">{{ $ticket->ticket_code }}</span></p>

        <div class="mt-4 grid gap-8 lg:grid-cols-[1.6fr_1fr]">
            <div class="space-y-8">
                <section class="rounded-xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-navy">{{ config('wbs.tracking.details') }}</h2>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        @foreach ([
                            config('wbs.tracking.classification') => $ticket->klasifikasi ?? 'Pengaduan',
                            config('wbs.tracking.type') => config('wbs.jenis.'.$ticket->jenis_pengaduan, str_replace('_', ' ', (string) $ticket->jenis_pengaduan)),
                            'Pelapor' => $ticket->nama_pelapor ?: 'Anonim',
                            'Terlapor' => $ticket->nama_terlapor ?: config('wbs.not_available'),
                            config('wbs.tracking.incident_date') => $ticket->tanggal_kejadian?->translatedFormat('d F Y') ?? config('wbs.not_available'),
                            config('wbs.tracking.received_at') => $ticket->created_at->translatedFormat('d F Y, H:i').' '.config('wbs.timezone_label', 'WIB'),
                        ] as $k => $v)
                            <div>
                                <dt class="text-slate-500">{{ $k }}</dt>
                                <dd class="font-semibold text-slate-800">{{ $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <h3 class="mt-6 text-sm text-slate-500">{{ config('wbs.tracking.description') }}</h3>
                    <p class="mt-1 whitespace-pre-line rounded-lg bg-mist p-4 text-sm leading-relaxed text-slate-700">{{ $ticket->uraian }}</p>
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-bold text-navy">{{ config('wbs.tracking.responses') }}</h2>
                    @if ($progressEntries->isNotEmpty())
                        <ul class="mt-4 space-y-3">
                            @foreach ($progressEntries as $p)
                                <li class="rounded-lg bg-mist p-4 text-sm">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <strong class="text-navy">{{ config('wbs.steps.'.ucfirst($p->status).'.title', ucfirst($p->status)) }}</strong>
                                            @if ($p->user?->nama)
                                                <span class="rounded border border-slate-200 bg-white px-2 py-0.5 text-xs font-medium text-slate-600">{{ $p->user->nama }}</span>
                                            @endif
                                        </div>
                                        <time class="text-xs text-slate-500">{{ $p->created_at->translatedFormat('d F Y, H:i') }} {{ config('wbs.timezone_label', 'WIB') }}</time>
                                    </div>
                                    <p class="mt-2 leading-relaxed text-slate-700">{{ $p->catatan_admin }}</p>

                                    @if (!empty($p->bukti_admin))
                                        <div class="mt-3 border-t border-slate-200 pt-3">
                                            <p class="mb-2 text-xs font-semibold text-slate-600">{{ config('wbs.tracking.attachments') }}</p>
                                            <ul class="flex flex-wrap gap-2">
                                                @foreach ($p->bukti_admin as $fileIndex => $filePath)
                                                    @php
                                                        $fileName = basename($filePath);
                                                        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                        $lampiranUrl = route('lacak.lampiran', [
                                                            'ticketCode' => $ticket->ticket_code,
                                                            'fileIndex' => $fileIndex,
                                                            'progress_id' => $p->id,
                                                        ]);
                                                    @endphp
                                                    <li wire:key="progress-{{ $p->id }}-attachment-{{ $fileIndex }}">
                                                        <button type="button"
                                                                data-popup-url="{{ $lampiranUrl }}"
                                                                data-popup-title="{{ $fileName }}"
                                                                data-popup-ext="{{ $ext }}"
                                                                class="js-open-bukti inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-navy transition hover:border-blue hover:bg-blue/5">
                                                            <span aria-hidden="true">↗</span>
                                                            {{ config('wbs.tracking.open_attachment') }} · {{ $fileName }}
                                                        </button>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-4 rounded-lg bg-mist p-4 text-sm italic text-slate-500">Belum ada catatan atau tanggapan resmi dari tim pemeriksa untuk saat ini.</p>
                    @endif
                </section>
            </div>

            <section class="h-fit rounded-xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-bold text-navy">{{ config('wbs.tracking.status') }}</h2>
                <ol class="mt-5 space-y-6 border-l-2 border-slate-200 pl-6">
                    @foreach (config('wbs.steps') as $step)
                        @php $done = $loop->index < $now; $cur = $loop->index === $now; @endphp
                        <li class="relative" @if ($cur) aria-current="step" @endif>
                            <span class="absolute -left-[34px] top-0.5 flex h-5 w-5 items-center justify-center rounded-full text-[11px] font-bold text-white
                                {{ $done || ($cur && $loop->last) ? 'bg-green' : ($cur ? 'bg-navy ring-4 ring-blue/25' : 'bg-slate-300') }}">{{ $done || ($cur && $loop->last) ? '✓' : '' }}</span>
                            <p class="text-sm font-bold {{ $done || $cur ? 'text-navy' : 'text-slate-400' }}">{{ $step['title'] }}@if ($cur)<span class="ml-2 text-xs font-semibold text-blue">{{ config('wbs.tracking.current_step') }}</span>@endif</p>
                            <p class="text-xs {{ $done || $cur ? 'text-slate-600' : 'text-slate-400' }}">{{ $step['desc'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    @endisset

    @if (! isset($ticket) && ! isset($error))
        <p class="mt-12 text-center text-slate-500">{{ config('wbs.tracking.search_prompt') }}</p>
    @endif
</div>

{{-- Modal / Pop-up Bukti Admin --}}
<div id="bukti-popup"
     role="dialog"
     aria-modal="true"
     aria-labelledby="bukti-popup-title"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-4">
    <div class="flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
        <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-3.5">
            <h3 id="bukti-popup-title" class="truncate text-sm font-bold text-navy">Bukti Lampiran</h3>
            <button id="bukti-popup-close"
                    type="button"
                    aria-label="Tutup pop-up bukti"
                    class="rounded-lg px-2.5 py-1 text-lg font-bold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800">
                &times;
            </button>
        </div>

        <div id="bukti-popup-body" class="flex min-h-[260px] flex-1 items-center justify-center overflow-auto bg-slate-50 p-4">
            <img id="bukti-popup-img" src="" alt="" class="hidden max-h-[75vh] max-w-full rounded-lg object-contain">
            <iframe id="bukti-popup-frame" src="" title="Pratinjau Dokumen" class="hidden h-[72vh] w-full rounded-lg border border-slate-200 bg-white"></iframe>
            <p id="bukti-popup-fallback" class="hidden text-sm text-slate-600"></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('bukti-popup');
    if (!modal) return;

    const titleEl = document.getElementById('bukti-popup-title');
    const closeBtn = document.getElementById('bukti-popup-close');
    const imgEl = document.getElementById('bukti-popup-img');
    const frameEl = document.getElementById('bukti-popup-frame');
    const fallbackEl = document.getElementById('bukti-popup-fallback');
    let lastTrigger = null;

    function resetContent() {
        imgEl.classList.add('hidden');
        imgEl.removeAttribute('src');
        imgEl.alt = '';

        frameEl.classList.add('hidden');
        frameEl.removeAttribute('src');

        fallbackEl.classList.add('hidden');
        fallbackEl.textContent = '';
    }

    function openPopup(triggerBtn) {
        lastTrigger = triggerBtn;
        const url = triggerBtn.dataset.popupUrl;
        const fileTitle = triggerBtn.dataset.popupTitle || 'Bukti Lampiran';
        const ext = (triggerBtn.dataset.popupExt || '').toLowerCase();

        resetContent();
        titleEl.textContent = fileTitle;

        const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (imageExts.includes(ext)) {
            imgEl.src = url;
            imgEl.alt = fileTitle;
            imgEl.classList.remove('hidden');
        } else if (ext === 'pdf') {
            frameEl.src = url;
            frameEl.classList.remove('hidden');
        } else {
            fallbackEl.textContent = 'Pratinjau langsung tidak tersedia untuk format ini.';
            fallbackEl.classList.remove('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        closeBtn.focus();
    }

    function closePopup() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        resetContent();
        if (lastTrigger) {
            lastTrigger.focus();
            lastTrigger = null;
        }
    }

    document.querySelectorAll('.js-open-bukti').forEach((btn) => {
        btn.addEventListener('click', () => openPopup(btn));
    });

    closeBtn.addEventListener('click', closePopup);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closePopup();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closePopup();
        }
    });
});
</script>
@endpush