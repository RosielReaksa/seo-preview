<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    /**
     * Top-level application paths that cannot be claimed by dynamic page slugs.
     *
     * @var array<int, string>
     */
    public const array RESERVED_SLUGS = ['admin', 'login', 'logout', 'dashboard', 'api', 'up', 'sitemap'];

    protected $fillable = [
        'title',
        'slug',
        'content',
        'seo_title',
        'meta_description',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function metaTitle(): string
    {
        return filled($this->seo_title) ? trim((string) $this->seo_title) : $this->title;
    }

    public function metaDescription(): string
    {
        if (filled($this->meta_description)) {
            return Str::squish((string) $this->meta_description);
        }

        return Str::limit(Str::squish(strip_tags((string) $this->content)), 155);
    }

    public function url(): string
    {
        return url('/'.$this->slug);
    }
}
