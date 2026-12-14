@extends('layouts.public')
@section('title', config('wbs.navigation.links.home'))
@section('content')
@php
    $homepage = config('wbs.homepage');
    $steps = config('wbs.steps');
    $ticketProgressIndex = array_search($homepage['ticket']['status'], array_keys($steps), true);
    $ticketProgressStep = $steps[$homepage['ticket']['status']];
    $ticketProgressLabel = strtr($homepage['ticket']['progress_label'], [
        ':current' => (string) ($ticketProgressIndex + 1),
        ':total' => (string) count($steps),
        ':title' => mb_strtolower($ticketProgressStep['title']),
    ]);
    $description = str_replace(
        [':brand', ':organization'],
        [config('wbs.brand'), config('wbs.org')],
        $homepage['description'],
    );
    $flowDescription = str_replace(':count', (string) count($steps), $homepage['flow']['description']);
    $valuesDescription = str_replace(':organization', config('wbs.org'), $homepage['values']['description']);
@endphp

<style>
    .scroll-reveal {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        transition-delay: var(--reveal-delay, 0ms);
        will-change: opacity, transform;
    }

    .scroll-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .scroll-reveal {
            opacity: 1;
            transform: none;
            transition: none;
            will-change: auto;
        }
    }
</style>

<section class="bg-mist">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 md:grid-cols-[1.1fr_0.9fr] md:gap-16 md:py-20">
        <div>
            <h1 class="max-w-2xl text-4xl font-extrabold leading-[1.04] tracking-tighter text-navy sm:text-5xl">{{ $homepage['title'] }}</h1>
            <p class="mt-5 max-w-xl text-sm leading-relaxed text-slate-600 md:text-base">{{ $description }}</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('laporan.form') }}" class="btn-primary !px-6 !py-3.5">{{ $homepage['actions']['report'] }}</a>
                <a href="{{ route('lacak.status') }}" class="btn-ghost !px-6 !py-3.5">{{ $homepage['actions']['track'] }}</a>
            </div>
            <ul class="mt-6 flex flex-wrap gap-x-5 gap-y-2 text-xs font-semibold text-slate-700 sm:text-sm">
                @foreach ($homepage['promises'] as $promise)
                    <li class="flex items-start gap-1.5">
                        <span class="font-extrabold text-green" aria-hidden="true">✓</span>
                        <span>{{ $promise }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="relative mx-auto w-full max-w-md p-3" role="img" aria-label="{{ $homepage['ticket']['aria_label'] }}">
            <div class="absolute inset-3 left-7 top-7 rotate-[4deg] rounded-[1.25rem] bg-blue" aria-hidden="true"></div>
            <div class="relative -rotate-2 overflow-hidden rounded-[1.25rem] bg-navy text-white shadow-2xl shadow-navy-deep/30">
                <div class="px-6 pb-6 pt-7 sm:px-7">
                    <p class="text-xs text-sky-200">{{ $homepage['ticket']['code_label'] }}</p>
                    <p class="mt-1.5 whitespace-nowrap font-mono text-xl font-bold tracking-wide sm:text-2xl">{{ config('wbs.ticket_example') }}</p>
                    <span class="mt-3 inline-block rounded-full bg-green px-3 py-1 text-xs font-bold">{{ $homepage['ticket']['status'] }}</span>
                </div>
                <div class="relative border-t-2 border-dashed border-white/35" aria-hidden="true">
                    <span class="absolute -left-3.5 -top-3.5 size-7 rounded-full bg-mist"></span>
                    <span class="absolute -right-3.5 -top-3.5 size-7 rounded-full bg-mist"></span>
                </div>
                <div class="px-6 pb-6 pt-5 sm:px-7">
                    <div class="flex gap-1.5" aria-hidden="true">
                        @foreach ($steps as $step)
                            <span class="h-1.5 flex-1 rounded-full {{ $loop->index <= $ticketProgressIndex ? 'bg-green' : 'bg-white/25' }}"></span>
                        @endforeach
                    </div>
                    <p class="mt-3 text-xs text-sky-100">{{ $ticketProgressLabel }}</p>
                    <div class="ticket-barcode mt-4 h-8 text-white/55" aria-hidden="true"></div>
                </div>
                <div class="flex h-2" aria-hidden="true">
                    <span class="flex-1 bg-green"></span>
                    <span class="flex-1 bg-orange"></span>
                    <span class="flex-1 bg-blue"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-slate-200 bg-white">
    <div class="mx-auto grid max-w-6xl items-start gap-10 px-6 py-14 md:grid-cols-[0.8fr_1.7fr] md:gap-16 md:py-16">
        <div class="scroll-reveal">
            <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-navy">{{ $homepage['flow']['title'] }}</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $flowDescription }}</p>
        </div>
        <ol class="border-b border-slate-200">
            @foreach ($steps as $status => $step)
                <li class="scroll-reveal grid grid-cols-[3.25rem_1fr] items-center gap-3 border-t border-slate-200 py-4 sm:grid-cols-[4rem_1fr_auto] sm:gap-4"
                    style="--reveal-delay: {{ $loop->index * 110 }}ms;">
                    <span class="text-3xl font-extrabold tracking-tight {{ $loop->last ? 'text-green' : 'text-blue' }}">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <div>
                        <h3 class="text-sm font-bold text-navy sm:text-base">{{ $step['title'] }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">{{ $step['desc'] }}</p>
                    </div>
                    <span class="col-start-2 w-fit rounded-full border border-slate-300 px-2.5 py-1 text-[10px] font-semibold text-slate-600 sm:col-start-auto sm:text-xs">{{ $status }}</span>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="border-t border-slate-200 bg-mist text-navy">
    <div class="mx-auto grid max-w-6xl gap-10 px-6 py-14 md:grid-cols-[0.9fr_1.3fr] md:gap-16 md:py-16">
        <div class="scroll-reveal">
            <span class="block h-1 w-9 rounded-full bg-orange" aria-hidden="true"></span>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-navy">{{ $homepage['values']['title'] }}</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $valuesDescription }}</p>
            <ul class="mt-5 space-y-2 text-xs font-semibold text-slate-700 sm:text-sm">
                @foreach ($homepage['promises'] as $promise)
                    <li class="flex gap-2">
                        <span class="font-extrabold text-green" aria-hidden="true">✓</span>
                        <span>{{ $promise }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <dl class="grid content-start gap-6 sm:grid-cols-2 sm:gap-x-8 sm:gap-y-5">
            @foreach ($homepage['values']['principles'] as $title => $description)
                <div class="scroll-reveal rounded-xl border border-slate-200/90 bg-white p-4 shadow-2xs"
                     style="--reveal-delay: {{ $loop->index * 110 }}ms;">
                    <dt class="text-base font-bold text-navy">{{ $title }}</dt>
                    <dd class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">{{ str_replace(':organization', config('wbs.org'), $description) }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.scroll-reveal');
        if (!items.length) return;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            items.forEach(el => el.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        items.forEach(el => observer.observe(el));
    });
</script>
@endsection