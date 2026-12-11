@php
    $initial = [
        'title' => old('title', $page?->title ?? ''),
        'slug' => old('slug', $page?->slug ?? ''),
        'seoTitle' => old('seo_title', $page?->seo_title ?? ''),
        'metaDescription' => old('meta_description', $page?->meta_description ?? ''),
        'content' => old('content', $page?->content ?? ''),
        'appUrl' => rtrim(config('app.url'), '/'),
    ];
@endphp

<form method="POST" action="{{ $action }}" x-data="seoForm(@js($initial))" class="grid gap-6 lg:grid-cols-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="space-y-5 lg:col-span-3">
        <div class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div>
                <label for="title" class="mb-1 block text-sm font-semibold text-gray-700">Title</label>
                <input id="title" name="title" type="text" x-model="title" value="{{ old('title', $page?->title ?? '') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="mb-1 block text-sm font-semibold text-gray-700">
                    URL slug <span class="font-normal text-gray-400">(optional)</span>
                </label>
                <div class="flex overflow-hidden rounded-lg border border-gray-300 focus-within:border-orange-500">
                    <span class="flex items-center border-r border-gray-200 bg-gray-50 px-3 text-sm text-gray-500">
                        {{ parse_url(config('app.url'), PHP_URL_HOST) }}/
                    </span>
                    <input id="slug" name="slug" type="text" x-model="slug" @input="slugTouched = true"
                           placeholder="auto-generated-from-title"
                           class="w-full px-3 py-2 text-sm focus:outline-none">
                </div>
                <p class="mt-1 text-xs text-gray-500">Leave blank to generate it automatically from the title.</p>
                @error('slug')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="content" class="mb-1 block text-sm font-semibold text-gray-700">Content</label>
                <textarea id="content" name="content" rows="10" x-model="content"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">{{ old('content', $page?->content ?? '') }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900">Search engine optimization</h2>
                <span class="text-xs text-gray-400">What Google shows</span>
            </div>

            <div>
                <div class="mb-1 flex items-center justify-between">
                    <label for="seo_title" class="block text-sm font-semibold text-gray-700">
                        SEO title <span class="font-normal text-gray-400">(optional)</span>
                    </label>
                    <span class="text-xs"
                          :class="seoTitle.length > 60 ? 'font-semibold text-red-600' : 'text-gray-500'"
                          x-text="seoTitle.length + ' / 60'"></span>
                </div>
                <input id="seo_title" name="seo_title" type="text" x-model="seoTitle" placeholder="Defaults to the page title"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                @error('seo_title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="mb-1 flex items-center justify-between">
                    <label for="meta_description" class="block text-sm font-semibold text-gray-700">
                        Meta description <span class="font-normal text-gray-400">(optional)</span>
                    </label>
                    <span class="text-xs"
                          :class="metaDescription.length > 160 ? 'font-semibold text-red-600' : 'text-gray-500'"
                          x-text="metaDescription.length + ' / 160'"></span>
                </div>
                <textarea id="meta_description" name="meta_description" rows="3" x-model="metaDescription"
                          placeholder="A short summary shown under the title in search results"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none"></textarea>
                @error('meta_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_published" value="1"
                       @checked(old('is_published', $page?->is_published ?? true))
                       class="rounded border-gray-300">
                Published
            </label>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-orange-600 px-5 py-2 text-sm font-semibold text-white hover:bg-orange-700">
                {{ $page ? 'Save changes' : 'Create page' }}
            </button>
            <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
        </div>
    </div>

    <aside class="lg:col-span-2">
        <div class="sticky top-6 space-y-3">
            <div>
                <h2 class="text-sm font-semibold text-gray-700">Search engine preview</h2>
                <p class="text-xs text-gray-500">Live preview — updates as you type</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-700">SC</span>
                    <div class="text-xs leading-tight">
                        <div class="font-medium text-gray-800">{{ config('app.name') }}</div>
                        <div class="text-gray-500" x-text="urlDisplay"></div>
                    </div>
                </div>
                <div class="mt-2 text-xl leading-snug" style="color: #1a0dab" x-text="previewTitle"></div>
                <div class="mt-1 text-sm leading-relaxed" style="color: #4d5156" x-text="previewDescription"></div>
            </div>

            <p class="text-xs text-gray-500">
                Google usually shows about 60 characters of the title and 160 of the description.
                The counters turn red when you go over.
            </p>
        </div>
    </aside>
</form>
