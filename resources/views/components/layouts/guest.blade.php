@props(['title' => null, 'heading' => null, 'subheading' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-slate-900 antialiased">
    <div class="flex min-h-full flex-col items-center justify-center px-4 py-12">
        <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2 text-xl font-bold" data-testid="brand">
            <x-logo class="size-8" />
            TaskFlow
        </a>

        <div class="w-full max-w-md">
            @if ($heading)
                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $heading }}</h1>
                    @if ($subheading)
                        <p class="mt-2 text-sm text-slate-600">{{ $subheading }}</p>
                    @endif
                </div>
            @endif

            <x-flash />

            <div class="card p-6 sm:p-8">
                {{ $slot }}
            </div>

            @isset($footer)
                <p class="mt-6 text-center text-sm text-slate-600">{{ $footer }}</p>
            @endisset
        </div>
    </div>
</body>
</html>
