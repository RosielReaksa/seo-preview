<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_published_pages_only(): void
    {
        Page::factory()->create(['title' => 'About Us', 'is_published' => true]);
        Page::factory()->create(['title' => 'Secret Menu', 'is_published' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('About Us')
            ->assertDontSee('Secret Menu');
    }

    public function test_published_page_shows_seo_meta_and_open_graph_tags(): void
    {
        Page::factory()->create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'seo_title' => 'About Sunrise Coffee',
            'meta_description' => 'Fresh Cambodian coffee every morning.',
            'is_published' => true,
        ]);

        $canonical = url('/about-us');

        $this->get('/about-us')
            ->assertOk()
            ->assertSee('<title>About Sunrise Coffee</title>', false)
            ->assertSee('name="description" content="Fresh Cambodian coffee every morning."', false)
            ->assertSee('<link rel="canonical" href="'.$canonical.'">', false)
            ->assertSee('<meta property="og:url" content="'.$canonical.'">', false);
    }

    public function test_draft_page_returns_404(): void
    {
        Page::factory()->create(['slug' => 'secret', 'is_published' => false]);

        $this->get('/secret')->assertNotFound();
    }

    public function test_sitemap_lists_home_and_published_pages_only(): void
    {
        $published = Page::factory()->create(['slug' => 'about-us', 'is_published' => true]);
        $draft = Page::factory()->create(['slug' => 'secret', 'is_published' => false]);

        $content = $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertStringContainsString('<loc>'.url('/').'</loc>', $content);
        $this->assertStringContainsString($published->url(), $content);
        $this->assertStringNotContainsString($draft->url(), $content);
    }
}
