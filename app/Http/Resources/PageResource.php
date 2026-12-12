<?php

namespace App\Http\Resources;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Page
 */
class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'url' => $this->url(),
            'content' => $this->content,
            'seo_title' => $this->seo_title,
            'meta_title' => $this->metaTitle(),
            'meta_description' => $this->metaDescription(),
            'is_published' => $this->is_published,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
