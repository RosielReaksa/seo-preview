@extends('layouts.site')

@section('content')
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-gray-900">Welcome to {{ config('app.name') }}</h1>
        <p class="mt-2 text-gray-600">Fresh coffee roasted every morning in Phnom Penh.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($pages as $page)
            <a href="{{ route('page.show', $page->slug) }}"
               class="group rounded-xl border border-orange-100 bg-white p-5 shadow-sm transition hover:shadow-md">
                <h2 class="text-lg font-semibold text-orange-700 group-hover:underline">{{ $page->title }}</h2>
                <p class="mt-2 line-clamp-3 wrap-anywhere text-sm text-gray-600">{{ $page->metaDescription() }}</p>
            </a>
        @empty
            <p class="text-gray-500">No pages published yet.</p>
        @endforelse
    </div>
@endsection
