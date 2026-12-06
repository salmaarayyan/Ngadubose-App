@extends('layouts.public')
@section('title', 'Laporan berhasil dikirim')
@section('content')
@php
    $kodeTiket = session('kode_tiket');
@endphp

<div class="mx-auto flex min-h-[70vh] max-w-xl items-center justify-center px-6 py-16">
    <div class="w-full space-y-6 rounded-2xl border border-slate-200/90 bg-white p-8 text-center shadow-md">
        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50 text-4xl text-emerald-500 shadow-xs" aria-hidden="true">
            <i class="fas fa-check-circle"></i>
        </div>

        <div class="space-y-2">
            <h1 class="text-2xl font-black text-navy">Laporan Anda Berhasil Dikirim!</h1>
            <p class="text-sm leading-relaxed text-slate-600">
                Terima kasih telah berpartisipasi menjaga integritas pelayanan. Laporan Anda telah aman tersimpan di dalam sistem WBS {{ config('wbs.org') }}.
            </p>
        </div>

        <div class="space-y-3 rounded-2xl border border-slate-200 bg-mist p-5">
            <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Kode Tiket Pelacakan Anda</span>

            <p id="kode"
               class="inline-block select-all rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-1.5 font-mono text-2xl font-black tracking-wide text-emerald-600">
                {{ $kodeTiket ?: config('wbs.not_available', '-') }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                <button type="button"
                        id="salin"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-navy shadow-2xs transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue">
                    <i class="fas fa-copy" aria-hidden="true"></i>
                    <span id="salin-label">Salin kode</span>
                </button>

                <button type="button"
                        id="unduh"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-navy shadow-2xs transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue">
                    <i class="fas fa-download" aria-hidden="true"></i>
                    <span>Unduh kode tiket</span>
                </button>
            </div>

            <p class="pt-1 text-[11px] font-medium text-amber-600">
                <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                Silakan salin dan simpan kode ini dengan baik untuk memantau status perkembangan laporan Anda secara berkala.
            </p>
        </div>

        <div class="flex flex-col gap-3 pt-2 sm:flex-row">
            <a href="{{ route('lacak.status', $kodeTiket ? ['kode_tiket' => $kodeTiket] : []) }}"
               class="btn-primary flex-1 rounded-xl py-3">
                <i class="fas fa-search-location" aria-hidden="true"></i>
                <span>Lacak Status Sekarang</span>
            </a>
            <a href="{{ route('home') }}"
               class="btn-ghost flex-1 rounded-xl bg-slate-100/80 py-3 hover:bg-slate-200/70">
                <i class="fas fa-home" aria-hidden="true"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const salinBtn = document.getElementById('salin');
        const salinLabel = document.getElementById('salin-label');
        const unduhBtn = document.getElementById('unduh');
        const kodeEl = document.getElementById('kode');

        salinBtn?.addEventListener('click', async () => {
            const kode = kodeEl?.textContent.trim();
            if (!kode || kode === '-') return;

            try {
                await navigator.clipboard.writeText(kode);
                if (salinLabel) {
                    const prev = salinLabel.textContent;
                    salinLabel.textContent = 'Tersalin';
                    setTimeout(() => {
                        salinLabel.textContent = prev;
                    }, 1800);
                }
            } catch (_) {
                const range = document.createRange();
                range.selectNodeContents(kodeEl);
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
            }
        });

        unduhBtn?.addEventListener('click', () => {
            const kode = kodeEl?.textContent.trim();
            if (!kode || kode === '-') return;

            const konten = `Kode Tiket Pelacakan WBS - {{ config('wbs.org') }}\nKode Tiket: ${kode}\n`;
            const file = new Blob([konten], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(file);
            const link = document.createElement('a');
            link.href = url;
            link.download = `kode-tiket-${kode.toLowerCase()}.txt`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            window.setTimeout(() => URL.revokeObjectURL(url), 1000);
        });
    });
</script>
@endpush