@php
    $svg = fn (string $d) => '<svg class="size-5 shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';
    $pin = '<path d="M12 21s-7-6.2-7-11a7 7 0 0114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>';
    $social = [
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
        'facebook' => '<path d="M14 8h3V4h-3a4 4 0 00-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/>',
        'youtube' => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9l5 3-5 3z"/>',
    ];

    $contactLink = config('wbs.contact.email');
    $isUrlContact = is_string($contactLink) && \Illuminate\Support\Str::startsWith($contactLink, ['http://', 'https://']);

    $address = config('wbs.contact.address');
    $mapsEmbedUrl = config('wbs.footer.maps_embed_url')
        ?: ($address
            ? 'https://www.google.com/maps?q=' . urlencode($address) . '&output=embed'
            : null);
    $mapsExternalUrl = config('wbs.footer.maps_url')
        ?: ($address
            ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address)
            : null);
@endphp

<footer class="bg-navy-deep text-white">
    <div class="mx-auto grid max-w-6xl items-center gap-8 px-6 pb-8 pt-12 md:grid-cols-2">
        <div>
            <p class="text-xl font-bold uppercase tracking-wide">{{ config('wbs.org') }}</p>
            <ul class="mt-4 space-y-3 text-[15px] leading-relaxed text-slate-300">
                <li class="flex gap-3">{!! $svg($pin) !!}<span>{{ $address }}</span></li>
                @if ($contactLink)
                    <li class="flex gap-3">
                        {!! $svg($isUrlContact
                            ? '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>'
                            : '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>') !!}
                        <a
                            href="{{ $isUrlContact ? $contactLink : 'mailto:' . $contactLink }}"
                            @if ($isUrlContact) target="_blank" rel="noopener noreferrer" @endif
                            class="hover:underline"
                        >
                            {{ $contactLink }}
                        </a>
                    </li>
                @endif
                <li class="flex gap-3">{!! $svg('<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/>') !!}<span>{{ config('wbs.contact.phone') }}</span></li>
            </ul>
        </div>

        {{-- Peta tampil langsung di dalam footer --}}
        @if ($mapsEmbedUrl)
            <div class="relative h-44 w-full overflow-hidden rounded-xl border border-white/15 bg-white/5">
                <iframe
                    src="{{ $mapsEmbedUrl }}"
                    class="h-full w-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                    title="Peta lokasi {{ config('wbs.org') }}"
                ></iframe>

                @if ($mapsExternalUrl)
                    <a
                        href="{{ $mapsExternalUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1.5 rounded-lg bg-slate-900/90 px-3 py-1.5 text-xs font-medium text-white shadow transition hover:bg-slate-900"
                    >
                        {!! $svg($pin) !!}
                        <span>{{ config('wbs.footer.maps_link') }}</span>
                    </a>
                @endif
            </div>
        @else
            <div class="flex h-44 items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 text-center text-sm text-slate-400">
                {!! $svg($pin) !!}
                <span>{{ str_replace(':organization', config('wbs.org'), config('wbs.footer.maps_label')) }}</span>
            </div>
        @endif
    </div>

    <div class="mx-auto max-w-6xl px-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 py-5 text-[13px] text-slate-400">
            <p>© {{ date('Y') }} <b class="text-white">{{ strtoupper(config('wbs.org')) }}</b>. {{ config('wbs.footer.copyright') }}</p>
            <ul class="flex gap-4 text-slate-300">
                @foreach ($social as $nama => $d)
                    @if (config("wbs.social.$nama"))
                        <li><a href="{{ config("wbs.social.$nama") }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($nama) }}" class="hover:text-white">{!! $svg($d) !!}</a></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</footer>