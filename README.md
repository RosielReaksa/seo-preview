# Sunrise Coffee — SEO Preview (Dynamic Pages CMS)

A Laravel web application built for **Web and Cloud Technology Part II** (Faculty of Engineering, RUPP — Topic #8: **SEO Preview**).

Admins can create and edit dynamic pages with a **live Google-style search engine preview**, character limit guardrails, live `<head>` meta tag output, XML sitemap generation, and a Sanctum-secured RESTful API.

## Tech Stack

- **Backend:** PHP 8.5, Laravel 13, Laravel Sanctum, SQLite
- **Frontend:** Blade Templates, Alpine.js, Tailwind CSS v4, Vite
- **Testing:** PHPUnit 12

## Setup & Running Locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

- **Site URL:** `http://127.0.0.1:8000`
- **Admin Login:** `http://127.0.0.1:8000/login`
- **Demo Credentials:** `admin@example.com` / `password`

Run the automated test suite:

```bash
php artisan test --compact
```

## Key Features

- **Dynamic Pages CRUD:** Create, edit, publish/draft, and delete pages at `/admin/pages`.
- **Live Google SERP Preview:** Updates in real time as you type, with Desktop/Mobile toggle, 60/160-character warning counters, real ellipsis (`…`) truncation, and live generated `<head>` HTML tag preview.
- **Smart Fallbacks & Validation:**
  - `slug` auto-generates from `title` if blank, rejects reserved paths (`admin`, `login`, `logout`, `dashboard`, `api`, `up`, `sitemap`), and validates uniqueness before saving.
  - `metaTitle()` falls back to `title`; `metaDescription()` squishes whitespace, strips HTML tags, and falls back to the first 155 characters of `content`.
- **Public SEO Output & Sitemap:** Published pages render `<title>`, `<meta name="description">`, `<link rel="canonical">`, and Open Graph tags (`og:title`, `og:description`, `og:url`). Draft pages return `404` and stay excluded from `/sitemap.xml`.

---

## RESTful API Documentation

Base URL: `http://127.0.0.1:8000/api`

All responses use `application/json`. Write endpoints require a Laravel Sanctum Bearer token in the `Authorization` header:

```http
Accept: application/json
Content-Type: application/json
Authorization: Bearer <ACCESS_TOKEN>
```

### Endpoints

| Method | Endpoint | Auth | Description | Status Codes |
|---|---|---|---|---|
| `POST` | `/api/login` | Public | Exchange credentials for a Sanctum Bearer token | `200`, `401`, `422` |
| `POST` | `/api/logout` | Bearer | Revoke the current Bearer token | `200`, `401` |
| `GET` | `/api/pages` | Public | List published pages (paginated) | `200` |
| `GET` | `/api/pages/{slug}` | Public | Show one published page by slug | `200`, `404` |
| `POST` | `/api/pages` | Bearer | Create a new page | `201`, `401`, `422` |
| `PUT` / `PATCH` | `/api/pages/{id}` | Bearer | Update or partially update a page | `200`, `401`, `404`, `422` |
| `DELETE` | `/api/pages/{id}` | Bearer | Delete a page | `204`, `401`, `404` |

### Examples

#### 1. Authenticate (`POST /api/login`)

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password","device_name":"curl"}'
```

Response (`200 OK`):

```json
{
  "token_type": "Bearer",
  "access_token": "1|exampleSanctumToken...",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@example.com"
  }
}
```

#### 2. Read Published Page (`GET /api/pages/about-us`)

```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/pages/about-us
```

Response (`200 OK`):

```json
{
  "data": {
    "id": 1,
    "title": "About Us",
    "slug": "about-us",
    "url": "http://127.0.0.1:8000/about-us",
    "content": "Sunrise Coffee started in 2019...",
    "seo_title": "About Sunrise Coffee — Roasted Fresh Since 2019",
    "meta_title": "About Sunrise Coffee — Roasted Fresh Since 2019",
    "meta_description": "Meet the team behind Sunrise Coffee...",
    "is_published": true,
    "updated_at": "2026-12-11T00:00:00+00:00"
  }
}
```

#### 3. Create Page (`POST /api/pages`)

```bash
curl -X POST http://127.0.0.1:8000/api/pages \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <ACCESS_TOKEN>" \
  -d '{"title":"Weekend Special","content":"Free pastry with any latte.","is_published":true}'
```
