<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} · Simple task management</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-slate-900 antialiased">
    <header class="mx-auto flex max-w-6xl items-center justify-between px-4 py-5 sm:px-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold" data-testid="brand">
            <x-logo class="size-7" /> TaskFlow
        </a>
        <nav class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary" data-testid="go-to-dashboard">Go to dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-ghost" data-testid="nav-login">Sign in</a>
                <a href="{{ route('register') }}" class="btn-primary" data-testid="nav-register">Get started</a>
            @endauth
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 sm:px-6">
        <x-flash />

        <section class="py-16 text-center sm:py-24">
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Plan · Track · Finish</p>
            <h1 class="mx-auto mt-3 max-w-3xl text-4xl font-bold tracking-tight text-slate-900 sm:text-6xl" data-testid="hero-title">
                Get your tasks out of your head and into TaskFlow.
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-600">
                Organise work into projects, set priorities and due dates, and see what's overdue at a glance.
            </p>
            <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="btn-primary px-6 py-3 text-base" data-testid="hero-register">Create a free account</a>
                <a href="{{ route('login') }}" class="btn-secondary px-6 py-3 text-base" data-testid="hero-login">I already have an account</a>
            </div>
        </section>

        <section class="grid gap-6 pb-24 sm:grid-cols-3">
            @foreach ([
                ['Projects', 'Group related tasks and colour-code them so you can find them fast.'],
                ['Priorities & due dates', 'Know what matters most and never miss a deadline again.'],
                ['Search & filters', 'Find any task instantly by text, status, priority or project.'],
            ] as [$title, $body])
                <div class="card p-6">
                    <h2 class="font-semibold text-slate-900">{{ $title }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ $body }}</p>
                </div>
            @endforeach
        </section>
    </main>

    <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
        TaskFlow demo app &middot; built for QA testing
    </footer>
</body>
</html>
