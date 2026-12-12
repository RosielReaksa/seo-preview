<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/pages')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_see_pages_index(): void
    {
        $user = User::factory()->create();
        Page::factory()->create(['title' => 'About Us', 'is_published' => true]);

        $this->actingAs($user)
            ->get('/admin/pages')
            ->assertOk()
            ->assertSee('About Us');
    }

    public function test_page_can_be_created_with_auto_slug(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/pages', [
            'title' => 'Our Coffee Story',
            'content' => 'Great beans.',
            'is_published' => '1',
        ]);

        $response->assertRedirect('/admin/pages');
        $this->assertDatabaseHas('pages', [
            'slug' => 'our-coffee-story',
            'is_published' => true,
        ]);
    }

    public function test_title_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/pages', ['title' => ''])
            ->assertSessionHasErrors('title');
    }

    public function test_slug_must_be_unique(): void
    {
        $user = User::factory()->create();
        Page::factory()->create(['slug' => 'about-us']);

        $this->actingAs($user)
            ->post('/admin/pages', ['title' => 'About Us 2', 'slug' => 'about-us'])
            ->assertSessionHasErrors('slug');
    }

    public function test_duplicate_auto_generated_slug_fails_validation_without_500(): void
    {
        $user = User::factory()->create();
        Page::factory()->create(['title' => 'About Us', 'slug' => 'about-us']);

        $this->actingAs($user)
            ->post('/admin/pages', ['title' => 'About Us', 'slug' => ''])
            ->assertSessionHasErrors('slug');
    }

    public function test_reserved_slugs_are_rejected(): void
    {
        $user = User::factory()->create();

        foreach (['admin', 'login', 'api', 'sitemap'] as $reserved) {
            $this->actingAs($user)
                ->post('/admin/pages', ['title' => 'Reserved Page', 'slug' => $reserved])
                ->assertSessionHasErrors('slug');
        }
    }

    public function test_non_ascii_title_with_blank_slug_requires_manual_slug(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/pages', ['title' => 'អំពីយើង', 'slug' => ''])
            ->assertSessionHasErrors('slug');
    }

    public function test_page_can_be_updated_and_keeps_its_slug(): void
    {
        $user = User::factory()->create();
        $page = Page::factory()->create(['title' => 'Old', 'slug' => 'old-page', 'is_published' => true]);

        $this->actingAs($user)
            ->put('/admin/pages/'.$page->id, [
                'title' => 'New Title',
                'slug' => 'old-page',
                'is_published' => '0',
            ])
            ->assertRedirect('/admin/pages');

        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'title' => 'New Title',
            'slug' => 'old-page',
            'is_published' => false,
        ]);
    }

    public function test_page_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $page = Page::factory()->create();

        $this->actingAs($user)
            ->delete('/admin/pages/'.$page->id)
            ->assertRedirect('/admin/pages');

        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }
}
