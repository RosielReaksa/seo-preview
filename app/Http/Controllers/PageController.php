<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'pages' => Page::where('is_published', true)->latest()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('public.show', ['page' => $page]);
    }

    public function sitemap(): Response
    {
        return response()->view('public.sitemap', [
            'pages' => Page::where('is_published', true)->get(),
        ])->header('Content-Type', 'application/xml');
    }
}
