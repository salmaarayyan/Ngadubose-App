@extends('layouts.public')

@section('title', config('wbs.login.title'))

@section('content')
    <section class="mx-auto flex min-h-[65vh] max-w-6xl items-center justify-center px-6 py-12">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm sm:p-10">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-mist text-navy">
                    <i class="fas fa-shield-alt text-xl" aria-hidden="true"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-navy">{{ config('wbs.login.heading') }}</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ config('wbs.login.description') }}</p>
            </div>

            @if ($errors->has('login_error'))
                <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <i class="fas fa-exclamation-circle mt-0.5 text-red-600" aria-hidden="true"></i>
                    <span>{{ $errors->first('login_error') }}</span>
                </div>
            @endif

            <form action="{{ route('auth.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="label">{{ config('wbs.login.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           class="input" placeholder="{{ config('wbs.login.email_placeholder') }}">
                    @error('email')
                        <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password" class="label">{{ config('wbs.login.password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="input" placeholder="{{ config('wbs.login.password_placeholder') }}">
                    @error('password')
                        <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-slate-300 text-navy focus:ring-blue">
                    <span>{{ config('wbs.login.remember') }}</span>
                </label>

                <button type="submit" class="btn-primary w-full">
                    {{ config('wbs.login.submit') }}
                    <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </section>
@endsection