<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.create');
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        Page::create($this->pageData($request->validated(), $request));

        return redirect()->route('admin.pages.index')
            ->with('status', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', ['page' => $page]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $page->update($this->pageData($request->validated(), $request));

        return redirect()->route('admin.pages.index')
            ->with('status', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('status', 'Page deleted.');
    }

    private function pageData(array $data, StorePageRequest|UpdatePageRequest $request): array
    {
        $data['slug'] = Str::slug(($data['slug'] ?? '') ?: $data['title']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
