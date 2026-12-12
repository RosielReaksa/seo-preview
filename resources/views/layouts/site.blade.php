<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta-title', config('app.name'))</title>
    <meta name="description" content="@yield('meta-description', 'Fresh Cambodian coffee, roasted and brewed every morning in Phnom Penh.')">
    <link rel="canonical" href="@yield('canonical', url('/'))">
    <meta property="og:title" content="@yield('meta-title', config('app.name'))">
    <meta property="og:description" content="@yield('meta-description', 'Fresh Cambodian coffee, roasted and brewed every morning in Phnom Penh.')">
    <meta property="og:url" content="@yield('canonical', url('/'))">
    <meta property="og:type" content="website">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-orange-50 text-gray-800">
    <header class="border-b border-orange-100 bg-white">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold text-orange-700">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-600 text-sm text-white">SC</span>
                {{ config('app.name') }}
            </a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-orange-700">Home</a>
                <a href="{{ route('admin.pages.index') }}" class="rounded-lg border border-orange-200 px-3 py-1.5 text-orange-700 hover:bg-orange-50">Admin</a>
            </nav>
        </div>
    </header>
    <main class="mx-auto w-full max-w-4xl flex-1 px-4 py-10">
        @yield('content')
    </main>
    <footer class="border-t border-orange-100 bg-white py-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} {{ config('app.name') }} · Phnom Penh, Cambodia
    </footer>
</body>
</html>
