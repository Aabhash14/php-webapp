<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex h-full items-center justify-center px-4 font-sans antialiased">
    <div class="text-center" data-testid="error-page">
        <p class="text-sm font-semibold text-indigo-600" data-testid="error-code">{{ $code }}</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900" data-testid="error-title">{{ $title }}</h1>
        <p class="mt-3 text-slate-600">{{ $message }}</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="btn-primary mt-8" data-testid="error-home-link">Go back home</a>
    </div>
</body>
</html>
