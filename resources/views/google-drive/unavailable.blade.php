@extends('layouts.public')

@section('title', config('wbs.google_drive.public_title'))

@section('content')
    <section class="mx-auto max-w-3xl px-6 py-16">
        <div role="alert" class="rounded-2xl border border-amber-200 bg-white p-8 shadow-sm">
            <h1 class="text-xl font-bold text-navy">{{ config('wbs.google_drive.public_title') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ config('wbs.google_drive.public_unavailable') }}</p>
        </div>
    </section>
@endsection
