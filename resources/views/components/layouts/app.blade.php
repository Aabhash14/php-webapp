@props(['title' => null])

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
    @php($user = auth()->user())
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6" aria-label="Main">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-bold text-slate-900" data-testid="brand">
                    <x-logo class="size-7" />
                    TaskFlow
                </a>
                <div class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('dashboard') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('dashboard')]) data-testid="nav-dashboard">Dashboard</a>
                    <a href="{{ route('tasks.index') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('tasks.*')]) data-testid="nav-tasks">Tasks</a>
                    <a href="{{ route('projects.index') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('projects.*')]) data-testid="nav-projects">Projects</a>
                    @can('admin')
                        <a href="{{ route('admin.users.index') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('admin.*')]) data-testid="nav-admin">Admin</a>
                    @endcan
                </div>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative hidden md:block">
                    <button type="button" class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 text-sm font-medium text-slate-700 hover:bg-slate-100" data-toggle="user-menu" aria-expanded="false" aria-haspopup="true" data-testid="user-menu-button">
                        <span class="flex size-8 items-center justify-center rounded-full bg-indigo-600 text-xs font-semibold text-white">{{ $user->initials() }}</span>
                        <span data-testid="user-name">{{ $user->name }}</span>
                    </button>
                    <div id="user-menu" class="absolute right-0 z-20 mt-2 hidden w-56 rounded-xl bg-white p-1 shadow-lg ring-1 ring-slate-200" role="menu" data-testid="user-menu">
                        <div class="border-b border-slate-100 px-3 py-2">
                            <p class="text-xs text-slate-500">Signed in as</p>
                            <p class="truncate text-sm font-medium text-slate-900">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100" role="menuitem" data-testid="nav-profile">Profile settings</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-100" role="menuitem" data-testid="logout-button">Sign out</button>
                        </form>
                    </div>
                </div>

                <button type="button" class="btn-ghost md:hidden" data-toggle="mobile-menu" aria-expanded="false" aria-label="Open menu" data-testid="mobile-menu-button">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>
            </div>
        </nav>

        <div id="mobile-menu" class="hidden border-t border-slate-200 px-4 py-3 md:hidden" data-testid="mobile-menu">
            <div class="flex flex-col gap-1">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('tasks.index') }}" class="nav-link">Tasks</a>
                <a href="{{ route('projects.index') }}" class="nav-link">Projects</a>
                @can('admin')
                    <a href="{{ route('admin.users.index') }}" class="nav-link">Admin</a>
                @endcan
                <a href="{{ route('profile.edit') }}" class="nav-link">Profile settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full text-left">Sign out</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <x-flash />
        {{ $slot }}
    </main>
</body>
</html>
