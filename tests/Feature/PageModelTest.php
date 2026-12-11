<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_meta_helpers_fall_back_correctly(): void
    {
        $page = Page::factory()->make([
            'title' => 'About Us',
            'seo_title' => null,
            'meta_description' => null,
            'content' => 'Hello world content.',
        ]);

        $this->assertSame('About Us', $page->metaTitle());
        $this->assertSame('Hello world content.', $page->metaDescription());
    }

    public function test_meta_helpers_prefer_seo_fields(): void
    {
        $page = Page::factory()->make([
            'title' => 'About Us',
            'seo_title' => 'Best Coffee in Phnom Penh',
            'meta_description' => 'Custom description.',
        ]);

        $this->assertSame('Best Coffee in Phnom Penh', $page->metaTitle());
        $this->assertSame('Custom description.', $page->metaDescription());
    }
}
