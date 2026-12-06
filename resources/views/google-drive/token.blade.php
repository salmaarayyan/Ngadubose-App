
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $success ? config('wbs.google_drive.auth.connected_title') : config('wbs.google_drive.auth.failed_title') }}</title>
</head>
<body>
    <main>
        <h1>{{ $success ? config('wbs.google_drive.auth.connected_title') : config('wbs.google_drive.auth.failed_title') }}</h1>
        <p>{{ $message }}</p>
        @if (! $success)
            <p>{{ config('wbs.google_drive.auth.failed_message') }}</p>
        @endif
    </main>
</body>
</html>
