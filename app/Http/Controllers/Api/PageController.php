<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $pages = Page::where('is_published', true)
            ->latest('id')
            ->paginate(10);

        return PageResource::collection($pages);
    }

    public function show(string $slug): PageResource|JsonResponse
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if (! $page) {
            return response()->json(['message' => 'Page not found.'], 404);
        }

        return new PageResource($page);
    }

    public function store(StorePageRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->has('is_published')
            ? $request->boolean('is_published')
            : true;

        $page = Page::create($data);

        return (new PageResource($page))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdatePageRequest $request, Page $page): PageResource
    {
        $data = $request->validated();

        if ($request->has('is_published')) {
            $data['is_published'] = $request->boolean('is_published');
        }

        $page->update($data);

        return new PageResource($page->fresh());
    }

    public function destroy(Page $page): Response
    {
        $page->delete();

        return response()->noContent();
    }
}
