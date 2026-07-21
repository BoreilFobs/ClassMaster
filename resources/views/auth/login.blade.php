<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in · ClassMaster</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-gradient-to-br from-slate-900 via-indigo-900 to-slate-800 p-4">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600 text-2xl font-bold text-white shadow-lg">C</div>
            <h1 class="text-2xl font-bold text-white">ClassMaster</h1>
            <p class="text-sm text-indigo-200">School Management System</p>
        </div>

        <div class="rounded-2xl bg-white p-8 shadow-2xl">
            <h2 class="mb-1 text-lg font-semibold text-slate-800">Welcome back</h2>
            <p class="mb-6 text-sm text-slate-500">Sign in with your email or username.</p>

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="login" class="mb-1 block text-sm font-medium text-slate-700">Email or Username</label>
                    <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    Remember me
                </label>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    Sign in
                </button>
            </form>
        </div>

        <div class="mt-6 rounded-xl bg-white/10 p-4 text-xs text-indigo-100 backdrop-blur">
            <p class="mb-1 font-semibold text-white">Demo accounts (password: <span class="font-mono">password</span>)</p>
            <p>admin@school.com · teacher@school.com · accountant@school.com · student@school.com</p>
        </div>
    </div>
</body>
</html>
