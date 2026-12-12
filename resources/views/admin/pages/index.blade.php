@extends('layouts.admin')

@section('title', 'Pages')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pages</h1>
            <p class="text-sm text-gray-500">Create dynamic pages and preview how they look on Google.</p>
        </div>
        <a href="{{ route('admin.pages.create') }}"
           class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">
            + New page
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">URL</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Updated</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($pages as $page)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $page->title }}</td>
                        <td class="px-4 py-3 text-gray-500">/{{ $page->slug }}</td>
                        <td class="px-4 py-3">
                            @if ($page->is_published)
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">Published</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $page->updated_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($page->is_published)
                                <a href="{{ route('page.show', $page->slug) }}" target="_blank" rel="noopener"
                                   class="mr-3 text-gray-600 hover:underline">View</a>
                            @endif
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-orange-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="ml-3 inline"
                                  onsubmit="return confirm('Delete this page?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No pages yet. Create your first page.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pages->links() }}
    </div>
@endsection
