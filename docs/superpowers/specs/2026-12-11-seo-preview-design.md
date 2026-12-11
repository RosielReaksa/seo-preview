# SEO Preview Website — Design Spec

Date: 2026-12-11
Course: Web and Cloud Technology Part II (RUPP) — Topic "SEO Preview" (teams 8, 12, 14)
Status: Approved by the student in conversation (2026-12-11).

## 1. Goal

Build a small Laravel website where an admin creates dynamic pages. While creating or editing a page, the admin sees a **live Google-style search preview** of the page's title, URL and description. Public pages output the real SEO meta tags that search engines read.

## 2. Requirements (from the course assignment table)

1. User could create dynamic page.
2. While creating or editing page, there is a search preview on search engine.

## 3. Users

- **Admin** (any logged-in user): manages pages.
- **Visitor**: reads published pages.

## 4. Scope

Demo site theme: small business (coffee shop). English UI.

In scope:
- Session-based auth built into the app (`LoginController` + login view), with a seeded demo admin account.
- Pages CRUD: list / create / edit / delete.
- Page fields: title, slug, content, SEO title, meta description, published flag.
- Live SERP-style preview that updates as the admin types, with character counters (title limit 60, description limit 160, red when over).
- Public: homepage listing published pages; page view with `<title>`, meta description, Open Graph tags and canonical URL.
- `/sitemap.xml` for search engines.
- Feature tests.
- PPTX slide deck (12 slides).

Out of scope: deployment to a server, multi-role permissions, i18n, WYSIWYG editor, image uploads, content versioning.

## 5. Data model — `pages` table

| Column | Type | Rules |
|---|---|---|
| id | bigint, PK | auto |
| title | string(255) | required |
| slug | string(255), unique | required; auto-generated from title when left blank |
| content | longText | nullable |
| seo_title | string(255) | nullable; fallback = title |
| meta_description | string(255) | nullable; fallback = first 155 chars of content |
| is_published | boolean | default true |
| created_at / updated_at | timestamps | |

Model helper methods on `Page`:
- `metaTitle(): string` → `seo_title ?: title`
- `metaDescription(): string` → `meta_description ?: Str::limit(strip_tags(content), 155)`
- `url(): string` → `url('/'.$slug)` (canonical URL)

## 6. Routes

Public (registered AFTER the wildcard-safe order described below):
- `GET /` → home page, lists published pages (newest first)
- `GET /sitemap.xml` → XML sitemap of published pages
- `GET /{slug}` → public page view; 404 when missing or not published; slug constrained to `[A-Za-z0-9\-]+`

Admin (auth middleware):
- `GET /dashboard` → redirect to `/admin/pages`
- `GET /admin/pages` → index
- `GET /admin/pages/create` → create form
- `POST /admin/pages` → store
- `GET /admin/pages/{page}/edit` → edit form
- `PUT|PATCH /admin/pages/{page}` → update
- `DELETE /admin/pages/{page}` → destroy

Route order matters: `sitemap.xml`, `dashboard` and `admin` routes must be registered **before** the `/{slug}` wildcard.

## 7. Live preview behavior (Alpine.js)

The create/edit form wraps everything in a single Alpine component `seoForm(initial)`:

State: `title`, `slug`, `seoTitle`, `metaDescription`, `content`, `slugTouched` (bool).

Computed:
- `previewTitle` = `seoTitle || title || 'Page title'`
- `previewUrl` = `APP_URL + '/' + (slug || 'your-page-url')`
- `previewDescription` = `metaDescription || first 155 chars of content || 'Add a meta description so visitors see a summary in search results.'`

Rules:
- Typing in Title auto-fills Slug (lowercase, spaces → dashes, strip non `a-z0-9-`) **only while the admin has not edited the slug field** (`slugTouched = false`).
- Counters: title max 60, description max 160; counter turns red when over the limit.
- Preview card mimics Google: small grey URL line, blue `#1a0dab` title (~20px), grey `#4d5156` description, white card with border and soft shadow.

Server-side safety net (same rules, even if JS is off):
- Store slug via `Str::slug($data['slug'] ?: $data['title'])` when blank.
- `metaTitle()` / `metaDescription()` fallbacks live on the model, used by public views.

## 8. Public page metadata

For `GET /{slug}` the layout outputs:
- `<title>{{ $page->metaTitle() }}</title>`
- `<meta name="description" content="{{ $page->metaDescription() }}">`
- `<link rel="canonical" href="{{ $page->url() }}">`
- `og:title`, `og:description`, `og:url`

## 9. Feature tests

- Guest visiting `/admin/pages` is redirected to login.
- Authenticated user sees the pages index.
- Store creates a page and auto-generates the slug when blank.
- Validation: `title` required; `slug` unique.
- Public show returns 200 and contains `<title>` + meta description.
- Unpublished page returns 404 publicly.
- `sitemap.xml` lists published URLs only.

## 10. Deliverables

- Working app on SQLite with seeded data; demo login `admin@example.com` / `password`.
- Design spec + implementation plan (this file and its plan).
- `slides.pptx` — 12 slides (see §11).

## 11. Slides outline

1. Title slide — topic "SEO Preview", teams 8 / 12 / 14, course, instructor, member names (filled by team)
2. What is SEO?
3. Anatomy of a Google search result (title / URL / description)
4. Problem: pages without SEO meta look bad on Google
5. Our solution: dynamic pages + live SEO preview
6. Feature demo (screenshots of the working site)
7. How it works: database fields
8. Architecture: route → controller → view → meta tags
9. Code walkthrough (short snippets)
10. Demo / results (page vs. how it appears in search)
11. Challenges & lessons learned
12. Conclusion + Q&A

## 12. Acceptance criteria

- [ ] Admin can log in, create, edit and delete pages.
- [ ] The form shows a live preview card that updates while typing.
- [ ] Character counters warn (red) past 60 / 160 characters.
- [ ] Public page outputs title + meta description matching the SEO fields.
- [ ] Draft pages return 404 publicly and are absent from the sitemap.
- [ ] `php artisan test` passes.
- [ ] Team can run the site locally and demo it.
