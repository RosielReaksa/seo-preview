@extends('layouts.site')

@section('meta-title', $page->metaTitle())
@section('meta-description', $page->metaDescription())
@section('canonical', $page->url())

@section('content')
    <article class="rounded-2xl border border-orange-100 bg-white p-8 shadow-sm">
        <a href="{{ route('home') }}" class="text-sm text-orange-600 hover:underline">← Back to home</a>
        <h1 class="mt-4 text-3xl font-bold text-gray-900">{{ $page->title }}</h1>
        <p class="mt-1 text-sm text-gray-400">Last updated {{ $page->updated_at->format('F j, Y') }}</p>
        <div class="mt-6 wrap-anywhere leading-relaxed text-gray-700">{!! nl2br(e($page->content)) !!}</div>
    </article>
@endsection
