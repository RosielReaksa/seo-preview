# SEO Preview Website Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** A Laravel site where an admin creates dynamic pages and sees a live Google-style SEO preview while editing, with public pages outputting real meta tags and a sitemap.

**Architecture:** Standard Laravel MVC. `Page` model + `pages` table (SQLite). Auth via Breeze. Admin uses `PagesController` (resource) + Blade form with one Alpine component for the live preview. Public uses a small `PageController` (home, show, sitemap). Model helper methods own the SEO fallback logic so both the preview and the public views share one source of truth.

**Tech Stack:** Laravel 12 (PHP 8.5, XAMPP), Laravel Breeze (Blade + Tailwind + Alpine.js + Vite), SQLite, PHPUnit feature tests.

**Spec:** `docs/superpowers/specs/2026-12-11-seo-preview-design.md`

## Global Constraints

- PHP >= 8.2 (installed: 8.5.10), Composer 2.10, Node 24.
- Database: SQLite at `database/database.sqlite` (`DB_CONNECTION=sqlite` in `.env`).
- One admin role only — any authenticated user can manage pages.
- UI copy in English; title counter limit 60, description limit 160.
- No git repo in this folder — skip commit steps unless the user asks to init one.
- Wildcard `/{slug}` route must be registered after `/sitemap.xml` and `/admin/*`.

---

### Task 1: Scaffold Laravel + Breeze + SQLite

**Files:**
- Create: whole Laravel skeleton (composer), `database/database.sqlite`

- [ ] **Step 1:** `composer create-project laravel/laravel . --prefer-dist --no-interaction`
- [ ] **Step 2:** Keep the skeleton SQLite config; add `alpinejs` via npm for the live preview
- [ ] **Step 3:** `php artisan migrate` and `npm install && npm run build`
- [ ] **Verify:** `php artisan about | head -20` runs; `php artisan migrate:status` shows users/cache/jobs tables.

### Task 2: `Page` model + migration (TDD)

**Files:**
- Create: `database/migrations/xxxx_create_pages_table.php`, `app/Models/Page.php`, `database/factories/PageFactory.php`
- Test: `tests/Feature/PageModelTest.php`

Schema: `id`, `title` string 255, `slug` string 255 unique, `content` longText nullable, `seo_title` string 255 nullable, `meta_description` string 255 nullable, `is_published` boolean default true, timestamps.

Model: `$fillable = ['title','slug','content','seo_title','meta_description','is_published']`, cast `is_published` bool; helpers:

```php
public function metaTitle(): string
{
    return $this->seo_title ?: $this->title;
}

public function metaDescription(): string
{
    return $this->meta_description
        ?: Str::limit(strip_tags((string) $this->content), 155);
}

public function url(): string
{
    return url('/'.$this->slug);
}
```

- [ ] **Step 1:** Write failing test `test_meta_helpers_fall_back_correctly` — a page with empty `seo_title`/`meta_description` returns title as `metaTitle()` and the content excerpt as `metaDescription()`; with SEO fields set, they win.
- [ ] **Step 2:** `php artisan test --filter=PageModelTest` → FAIL (class missing).
- [ ] **Step 3:** Create migration, model, factory (`title`, unique `slug`, `content` paragraph, random SEO fields, published).
- [ ] **Step 4:** `php artisan migrate` then test → PASS.

### Task 3: Admin CRUD backend (TDD)

**Files:**
- Create: `app/Http/Controllers/Admin/PageController.php`, `app/Http/Requests/StorePageRequest.php`, `app/Http/Requests/UpdatePageRequest.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/AdminPagesTest.php`

Validation rules (both requests; update adds `ignore($this->route('page'))` on the unique rule):

```php
'title' => ['required', 'string', 'max:255'],
'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/', Rule::unique('pages', 'slug')->ignore($ignoreId)],
'content' => ['nullable', 'string'],
'seo_title' => ['nullable', 'string', 'max:255'],
'meta_description' => ['nullable', 'string', 'max:255'],
'is_published' => ['boolean'],
```

Controller `store()`:

```php
$data = $request->validated();
$data['slug'] = Str::slug($data['slug'] ?? '' ?: $data['title']);
$data['is_published'] = $request->boolean('is_published');
Page::create($data);
return redirect()->route('admin.pages.index')->with('status', 'Page created.');
```

Routes (order matters — before wildcard):

```php
Route::get('/dashboard', fn () => redirect('/admin/pages'))->middleware('auth');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pages', App\Http\Controllers\Admin\PageController::class)
        ->except(['show']);
});
```

Tests: guest redirected to `/login`; authenticated user sees index (`GET /admin/pages` contains "Pages"); `POST /admin/pages` with title only creates page with slug `str::slug(title)`; missing title fails validation; duplicate slug fails; update keeps slug when unchanged.

- [ ] **Step 1:** Write the failing tests above.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement requests, controller, routes.
- [ ] **Step 4:** Run → PASS.

### Task 4: Admin views + live SEO preview (Alpine)

**Files:**
- Create: `resources/views/admin/pages/index.blade.php`, `create.blade.php`, `edit.blade.php`, `_form.blade.php`
- Modify: `resources/views/layouts/navigation.blade.php` (add "Pages" link)

`_form.blade.php` structure — one Alpine root:

```html
<div x-data="seoForm(@js([
        'title' => old('title', $page->title ?? ''),
        'slug' => old('slug', $page->slug ?? ''),
        'seoTitle' => old('seo_title', $page->seo_title ?? ''),
        'metaDescription' => old('meta_description', $page->meta_description ?? ''),
        'content' => old('content', $page->content ?? ''),
        'appUrl' => rtrim(config('app.url'), '/'),
    ]))">
```

Fields with `x-model` (`title`, `slug` with `@input="slugTouched = true"`, `seoTitle`, `metaDescription`, `content`), form posts to store/update with `@csrf` and `@method('PUT')` on edit.

`resources/js/app.js` adds the component (or inline `<script>` in the form):

```js
window.seoForm = (initial) => ({
    ...initial,
    slugTouched: Boolean(initial.slug),
    init() { this.$watch('title', (t) => { if (!this.slugTouched) this.slug = t.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, ''); }); },
    get previewTitle() { return this.seoTitle || this.title || 'Page title'; },
    get previewUrl() { return this.appUrl + '/' + (this.slug || 'your-page-url'); },
    get previewDescription() { return this.metaDescription || (this.content ? this.content.substring(0, 155) : 'Add a meta description so visitors see a summary in search results.'); },
});
```

Preview card (Google look): URL line `text-sm text-gray-600`, title `text-xl text-[#1a0dab]`, description `text-sm text-[#4d5156]`, white card `border border-gray-200 rounded-lg shadow-sm p-4`. Counters under inputs: `x-text="title.length + '/60'"` etc., `:class="title.length > 60 ? 'text-red-600' : 'text-gray-500'"`.

Delete buttons on index use a small form with `@method('DELETE')` + `confirm()`.

- [ ] **Step 1:** Build views + Alpine component.
- [ ] **Step 2:** `npm run build` succeeds.
- [ ] **Step 3:** Manual check after server start (Task 6).

### Task 5: Public site + sitemap (TDD)

**Files:**
- Create: `app/Http/Controllers/PageController.php`, `resources/views/public/layout.blade.php`, `resources/views/public/home.blade.php`, `resources/views/public/show.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/PublicPagesTest.php`

Routes:

```php
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')->name('page.show');
```

`show()`: `Page::where('slug', $slug)->where('is_published', true)->firstOrFail()`.

Public layout `<head>`:

```blade
<title>{{ $page->metaTitle() ?? config('app.name') }}</title>
<meta name="description" content="{{ $page->metaDescription() ?? '' }}">
<link rel="canonical" href="{{ $page->url() ?? url('/') }}">
<meta property="og:title" content="{{ $page->metaTitle() ?? config('app.name') }}">
<meta property="og:description" content="{{ $page->metaDescription() ?? '' }}">
<meta property="og:url" content="{{ $page->url() ?? url('/') }}">
```

Sitemap: `response()->view(...)->header('Content-Type', 'application/xml')` with `urlset` + `url/loc` per published page.

Tests: published page 200 and contains `$page->metaTitle()` + description; draft 404; sitemap contains published URL and not draft URL.

- [ ] **Step 1:** Write failing tests.
- [ ] **Step 2:** Run → FAIL.
- [ ] **Step 3:** Implement controller, views, routes.
- [ ] **Step 4:** Run → PASS.

### Task 6: Seeder + demo data

**Files:**
- Modify: `database/seeders/DatabaseSeeder.php`

Seed: demo user `admin@example.com` / `password`; three published pages ("About Us", "Our Menu", "Our Coffee Story") with good SEO titles/descriptions; one draft page to demo the 404/sitemap rule.

- [ ] `php artisan migrate:fresh --seed` succeeds.
- [ ] `php artisan test` all green.

### Task 7: Run + hand over

- [ ] `npm run build` (production assets).
- [ ] Start `php artisan serve` in background; report URL + `admin@example.com` / `password` to the student.
- [ ] Student tests in browser (their habit: they review a running build).

### Task 8: Slides (after the site is verified)

- [ ] Use the Presentations (pptx) skill to build 12 slides per spec §11 into `slides.pptx`.
- [ ] Capture real screenshots of the site for slides 6 and 10 (swap in if browser capture is unavailable — mark placeholders clearly).
