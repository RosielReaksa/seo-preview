@extends('layouts.admin')

@section('title', 'Edit page')

@section('content')
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit page: {{ $page->title }}</h1>

    @include('admin.pages._form', [
        'action' => route('admin.pages.update', $page),
        'method' => 'PUT',
        'page' => $page,
    ])
@endsection
