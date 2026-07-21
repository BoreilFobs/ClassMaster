<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} · School Management System</title>
    <x-brand-icons />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-gradient-to-br from-slate-950 via-sky-950 to-emerald-950 p-6 text-slate-900 antialiased">
    <main class="w-full max-w-3xl rounded-2xl border border-white/20 bg-white/95 p-8 text-center shadow-2xl shadow-slate-950/40 backdrop-blur sm:p-12">
        <x-application-logo variant="lockup" alt="{{ config('app.name') }} — School Management System" class="mx-auto h-auto w-full max-w-2xl" />
        <p class="mx-auto mt-8 max-w-xl text-base leading-7 text-slate-600">
            Manage students, academics, attendance, fees, communication, and reports from one connected workspace.
        </p>

        @if (Route::has('login'))
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="mt-8 inline-flex min-h-11 items-center justify-center rounded-lg bg-gradient-to-r from-sky-600 to-blue-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-900/20 transition hover:-translate-y-0.5">
                {{ auth()->check() ? 'Open dashboard' : 'Sign in to ClassMaster' }}
            </a>
        @endif
    </main>
</body>
</html>
