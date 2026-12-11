<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-orange-50 px-4">
    <div class="w-full max-w-md rounded-2xl border border-orange-100 bg-white p-8 shadow-sm">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-orange-600 font-bold text-white">SC</div>
            <h1 class="text-xl font-bold text-gray-900">Admin login</h1>
            <p class="text-sm text-gray-500">{{ config('app.name') }} page manager</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700" for="password">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300">
                Remember me
            </label>
            <button type="submit" class="w-full rounded-lg bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">
                Log in
            </button>
        </form>

        <div class="mt-6 rounded-lg bg-orange-50 px-4 py-3 text-xs text-gray-600">
            <p class="font-semibold text-gray-700">Demo account</p>
            <p>Email: admin@example.com</p>
            <p>Password: password</p>
        </div>

        <p class="mt-4 text-center text-sm">
            <a href="{{ route('home') }}" class="text-orange-600 hover:underline">← Back to website</a>
        </p>
    </div>
</body>
</html>
