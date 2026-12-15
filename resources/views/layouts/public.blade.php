<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Kode tiket pada URL tidak boleh bocor lewat header Referer --}}
    <meta name="referrer" content="no-referrer">
    <title>@yield('title') · {{ config('wbs.brand') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex min-h-screen flex-col bg-mist font-sans text-slate-800 antialiased">
    <a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:rounded focus:bg-white focus:px-3 focus:py-2">{{ config('wbs.skip_to_content') }}</a>
    @include('components.navbar')
    <main id="isi" class="flex-1">
        @yield('content')
    </main>
    @include('components.footer')
    @stack('scripts')
</body>
</html>
