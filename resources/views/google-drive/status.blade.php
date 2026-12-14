@extends('layouts.admin')

@section('content')
    @php
        $statusClasses = [
            'connected' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
            'disconnected' => 'border-red-200 bg-red-50 text-red-800',
            'unknown' => 'border-amber-200 bg-amber-50 text-amber-800',
        ];
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <header class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-black text-slate-800">{{ config('wbs.admin.google_drive.title') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ config('wbs.admin.google_drive.description') }}</p>
        </header>

        <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue/10 text-2xl text-blue">
                    <i class="fab fa-google-drive" aria-hidden="true"></i>
                </div>

                <div class="min-w-0 flex-1">
                    <span @class([
                        'inline-flex rounded-full border px-3 py-1 text-xs font-bold',
                        $statusClasses[$status],
                    ])>
                        @if ($status === 'connected')
                            <i class="fas fa-circle-check mr-2" aria-hidden="true"></i>
                        @elseif ($status === 'disconnected')
                            <i class="fas fa-circle-xmark mr-2" aria-hidden="true"></i>
                        @else
                            <i class="fas fa-circle-question mr-2" aria-hidden="true"></i>
                        @endif
                        {{ config('wbs.admin.google_drive.'.$status) }}
                    </span>

                    <p class="mt-4 text-sm leading-6 text-slate-600">{{ $message }}</p>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row">
                <a href="{{ route('admin.google-drive') }}"
                   class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <i class="fas fa-rotate" aria-hidden="true"></i>
                    {{ config('wbs.admin.google_drive.check_again') }}
                </a>

                @if ($status !== 'connected' && app()->environment('local'))
                    <a href="{{ route('google-drive.connect') }}"
                       class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-navy px-4 py-2.5 text-sm font-bold text-white transition hover:bg-navy-deep">
                        <i class="fas fa-link" aria-hidden="true"></i>
                        {{ config('wbs.admin.google_drive.connect') }}
                    </a>
                @elseif ($status !== 'connected')
                    <p class="self-center text-xs text-slate-500">{{ config('wbs.admin.google_drive.local_only') }}</p>
                @endif
            </div>
        </section>
    </div>
@endsection
