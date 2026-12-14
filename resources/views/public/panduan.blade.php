@extends('layouts.public')
@section('title', 'Panduan')
@section('content')
<section class="bg-navy text-white">
    <div class="mx-auto grid max-w-6xl items-center gap-8 px-6 py-14 md:grid-cols-[1.4fr_0.6fr] md:py-20">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-sky-200">Panduan penggunaan</p>
            <h1 class="mt-3 max-w-2xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Sampaikan laporan dengan mudah dan aman.</h1>
            <p class="mt-5 max-w-2xl text-sm leading-relaxed text-sky-100 sm:text-base">
                Ikuti langkah berikut untuk menyampaikan pengaduan, aspirasi, atau saran kepada {{ config('wbs.org') }} dan memantau tindak lanjutnya.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('laporan.form') }}" class="btn-primary !px-6 !py-3.5">Mulai buat laporan</a>
                <a href="{{ route('lacak.status') }}" class="inline-flex items-center rounded-lg border border-white/30 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">Lacak laporan</a>
            </div>
        </div>

        <aside class="rounded-2xl border border-white/15 bg-white/10 p-6">
            <p class="text-sm font-bold text-sky-100">Sebelum mulai</p>
            <ul class="mt-4 grid gap-3 text-sm text-white">
                <li class="flex gap-3"><span class="font-bold text-green" aria-hidden="true">✓</span><span>Anda dapat mengirim laporan tanpa membuat akun.</span></li>
                <li class="flex gap-3"><span class="font-bold text-green" aria-hidden="true">✓</span><span>Nama pelapor boleh dikosongkan jika ingin anonim.</span></li>
                <li class="flex gap-3"><span class="font-bold text-green" aria-hidden="true">✓</span><span>Simpan kode tiket untuk memeriksa perkembangan laporan.</span></li>
            </ul>
        </aside>
    </div>
</section>

<section id="buat-laporan" class="bg-mist">
    <div class="mx-auto max-w-6xl px-6 py-14 md:py-16">
        <div class="max-w-2xl">
            <p class="text-sm font-bold uppercase tracking-wider text-blue">01 · Kirim laporan</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-navy">Cara menyampaikan laporan</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">Pilih klasifikasi yang sesuai, isi informasi dengan jelas, lalu kirim melalui formulir.</p>
        </div>

        <ol class="mt-8 grid gap-4 md:grid-cols-3">
            <li class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="flex size-10 items-center justify-center rounded-full bg-blue/10 text-sm font-extrabold text-blue">1</span>
                <h3 class="mt-4 font-bold text-navy">Pilih jenis penyampaian</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Tentukan Pengaduan, Aspirasi, atau Informasi / Saran sesuai hal yang ingin Anda sampaikan.</p>
            </li>
            <li class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="flex size-10 items-center justify-center rounded-full bg-blue/10 text-sm font-extrabold text-blue">2</span>
                <h3 class="mt-4 font-bold text-navy">Lengkapi informasi</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Tuliskan judul dan uraian yang jelas. Untuk pengaduan, sertakan kronologi, waktu, lokasi, dan informasi yang diminta pada formulir.</p>
            </li>
            <li class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <span class="flex size-10 items-center justify-center rounded-full bg-blue/10 text-sm font-extrabold text-blue">3</span>
                <h3 class="mt-4 font-bold text-navy">Kirim dan simpan kode tiket</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Setelah berhasil dikirim, simpan kode tiket yang diberikan. Kode ini diperlukan untuk melihat status laporan.</p>
            </li>
        </ol>

        <div class="mt-6 rounded-xl border border-orange/30 bg-orange/10 p-5">
            <h3 class="font-bold text-navy">Lampiran dan kerahasiaan</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-700">Bukti pendukung bersifat opsional. Jika melampirkan foto atau dokumen, pastikan isinya relevan dan perhatikan informasi pribadi yang mungkin tercantum di dalam berkas.</p>
        </div>
    </div>
</section>

<section id="lacak-laporan" class="border-t border-slate-200 bg-white">
    <div class="mx-auto grid max-w-6xl gap-10 px-6 py-14 md:grid-cols-[0.8fr_1.2fr] md:py-16">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-blue">02 · Pantau proses</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-navy">Lacak perkembangan laporan</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">Buka halaman lacak laporan dan masukkan kode tiket yang Anda simpan setelah pengiriman.</p>
            <a href="{{ route('lacak.status') }}" class="btn-primary mt-6 inline-flex">Lacak laporan</a>
        </div>

        <ol class="divide-y divide-slate-200 rounded-xl border border-slate-200">
            @foreach (config('wbs.steps') as $step)
                <li class="flex gap-4 p-5">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-mist text-sm font-extrabold text-blue">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <div>
                        <h3 class="font-bold text-navy">{{ $step['title'] }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section id="faq" class="border-t border-slate-200 bg-mist">
    <div class="mx-auto max-w-6xl px-6 py-14 md:py-16">
        <div class="max-w-2xl">
            <p class="text-sm font-bold uppercase tracking-wider text-blue">03 · Pertanyaan umum</p>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-navy">Pertanyaan yang sering diajukan</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">Temukan jawaban singkat sebelum atau setelah menyampaikan laporan.</p>
        </div>

        <div class="mt-8 grid gap-3">
            <details class="group rounded-xl border border-slate-200 bg-white px-5 shadow-sm">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-bold text-navy">
                    Apakah saya harus membuat akun untuk melapor?
                    <span class="text-xl text-blue transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="border-t border-slate-100 pb-5 pt-4 text-sm leading-relaxed text-slate-600">
                    Tidak. Anda dapat mengirim laporan tanpa login dan tidak perlu membuat akun terlebih dahulu.
                </p>
            </details>

            <details class="group rounded-xl border border-slate-200 bg-white px-5 shadow-sm">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-bold text-navy">
                    Bisakah saya melapor secara anonim?
                    <span class="text-xl text-blue transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="border-t border-slate-100 pb-5 pt-4 text-sm leading-relaxed text-slate-600">
                    Ya. Nama pelapor bersifat opsional dan boleh dikosongkan jika Anda memilih untuk tetap anonim.
                </p>
            </details>

            <details class="group rounded-xl border border-slate-200 bg-white px-5 shadow-sm">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-bold text-navy">
                    Bagaimana cara melacak laporan saya?
                    <span class="text-xl text-blue transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="border-t border-slate-100 pb-5 pt-4 text-sm leading-relaxed text-slate-600">
                    Buka halaman <a href="{{ route('lacak.status') }}" class="font-bold text-blue underline underline-offset-2">Lacak laporan</a>, lalu masukkan kode tiket yang diberikan setelah laporan berhasil dikirim.
                </p>
            </details>

            <details class="group rounded-xl border border-slate-200 bg-white px-5 shadow-sm">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-bold text-navy">
                    Apa yang harus dilakukan jika lupa kode tiket?
                    <span class="text-xl text-blue transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="border-t border-slate-100 pb-5 pt-4 text-sm leading-relaxed text-slate-600">
                    Anda perlu menyimpan kembali kode tiket dari halaman konfirmasi atau bukti pengiriman. Tanpa kode tiket, status laporan tidak dapat dicari melalui halaman pelacakan.
                </p>
            </details>

            <details class="group rounded-xl border border-slate-200 bg-white px-5 shadow-sm">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-bold text-navy">
                    Jenis berkas apa saja yang boleh dilampirkan?
                    <span class="text-xl text-blue transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="border-t border-slate-100 pb-5 pt-4 text-sm leading-relaxed text-slate-600">
                    Anda dapat melampirkan bukti berupa JPG, JPEG, PNG, atau PDF maksimal 5 berkas, dengan ukuran setiap berkas hingga 5 MB.
                </p>
            </details>

            <details class="group rounded-xl border border-slate-200 bg-white px-5 shadow-sm">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-bold text-navy">
                    Apakah identitas dan lampiran saya dilindungi?
                    <span class="text-xl text-blue transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="border-t border-slate-100 pb-5 pt-4 text-sm leading-relaxed text-slate-600">
                    Informasi laporan diperlakukan secara tertutup dan digunakan untuk proses verifikasi serta tindak lanjut. Jangan sertakan data pribadi yang tidak relevan pada uraian atau lampiran.
                </p>
            </details>
        </div>
    </div>
</section>
@endsection
