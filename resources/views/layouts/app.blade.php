<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <x-brand-icons />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full overflow-x-hidden bg-slate-100 text-slate-900 antialiased">
<div class="dashboard-backdrop" aria-hidden="true"></div>
<div x-data="{ open: false }" class="premium-dashboard min-h-full">
    @include('partials.sidebar')

    <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-white/70 bg-white/80 px-4 shadow-sm backdrop-blur-xl sm:px-6">
            <button @click="open = true" class="rounded-lg border border-slate-200 bg-white/80 p-2 text-slate-500 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:text-slate-800 lg:hidden" aria-label="Open navigation">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </button>
            <x-application-logo alt="" class="h-9 w-9 shrink-0 lg:hidden" />
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">{{ config('app.name') }}</p>
                <h1 class="text-base font-semibold text-slate-900 sm:text-lg">@yield('header', 'Dashboard')</h1>
            </div>
            <div class="ml-auto flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs capitalize text-slate-500">{{ auth()->user()->role }}</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-sky-500 to-blue-700 text-sm font-bold text-white shadow-lg shadow-blue-900/20">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-lg border border-slate-200 bg-white/80 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:text-slate-900">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="dashboard-main relative p-4 sm:p-6 lg:p-8">
            <div class="dashboard-content mx-auto max-w-7xl">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>
</div>
<script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
