@extends('layouts.admin')

@section('title', 'Create page')

@section('content')
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Create page</h1>

    @include('admin.pages._form', [
        'action' => route('admin.pages.store'),
        'method' => 'POST',
        'page' => null,
    ])
@endsection
