<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_lists_only_published_pages(): void
    {
        Page::factory()->create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'is_published' => true,
        ]);
        Page::factory()->create([
            'title' => 'Secret Menu',
            'slug' => 'secret-menu',
            'is_published' => false,
        ]);

        $this->getJson('/api/pages')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'about-us');
    }

    public function test_api_returns_published_page_with_resolved_meta(): void
    {
        Page::factory()->create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'content' => 'Roasted daily in Phnom Penh.',
            'seo_title' => 'About Sunrise Coffee',
            'meta_description' => 'Meet the team.',
            'is_published' => true,
        ]);

        $this->getJson('/api/pages/about-us')
            ->assertOk()
            ->assertJsonPath('data.slug', 'about-us')
            ->assertJsonPath('data.content', 'Roasted daily in Phnom Penh.')
            ->assertJsonPath('data.meta_title', 'About Sunrise Coffee')
            ->assertJsonPath('data.meta_description', 'Meet the team.')
            ->assertJsonPath('data.url', url('/about-us'));
    }

    public function test_api_returns_json_404_for_draft_and_missing_pages(): void
    {
        Page::factory()->create([
            'slug' => 'secret-menu',
            'is_published' => false,
        ]);

        $this->getJson('/api/pages/secret-menu')->assertNotFound();
        $this->getJson('/api/pages/missing')->assertNotFound();
    }

    public function test_api_login_issues_bearer_token_and_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized();

        $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
            'device_name' => 'phpunit',
        ])
            ->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.email', 'admin@example.com')
            ->assertJsonStructure(['token_type', 'access_token', 'user' => ['id', 'name', 'email']]);
    }

    public function test_unauthenticated_write_requests_return_401(): void
    {
        $page = Page::factory()->create();

        $this->postJson('/api/pages', ['title' => 'New'])->assertUnauthorized();
        $this->putJson('/api/pages/'.$page->id, ['title' => 'Updated'])->assertUnauthorized();
        $this->patchJson('/api/pages/'.$page->id, ['title' => 'Patched'])->assertUnauthorized();
        $this->deleteJson('/api/pages/'.$page->id)->assertUnauthorized();
    }

    public function test_authenticated_bearer_token_can_create_update_delete_and_logout(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertOk();

        $token = $loginResponse->json('access_token');
        $headers = ['Authorization' => 'Bearer '.$token];

        $createResponse = $this->withHeaders($headers)
            ->postJson('/api/pages', [
                'title' => 'Holiday Hours',
                'content' => 'Open daily from 7 AM to 6 PM.',
                'seo_title' => 'Sunrise Coffee Holiday Hours',
            ])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'holiday-hours')
            ->assertJsonPath('data.meta_title', 'Sunrise Coffee Holiday Hours')
            ->assertJsonPath('data.is_published', true);

        $pageId = $createResponse->json('data.id');

        $this->withHeaders($headers)
            ->putJson('/api/pages/'.$pageId, [
                'title' => 'Updated Holiday Hours',
                'slug' => 'holiday-hours',
                'content' => 'Open daily from 6:30 AM to 7 PM.',
                'seo_title' => 'Updated Holiday Hours',
                'meta_description' => 'Check our holiday schedule.',
                'is_published' => true,
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated Holiday Hours')
            ->assertJsonPath('data.meta_description', 'Check our holiday schedule.');

        $this->withHeaders($headers)
            ->patchJson('/api/pages/'.$pageId, [
                'is_published' => false,
            ])
            ->assertOk()
            ->assertJsonPath('data.is_published', false)
            ->assertJsonPath('data.slug', 'holiday-hours');

        $this->getJson('/api/pages/holiday-hours')->assertNotFound();

        $this->withHeaders($headers)
            ->deleteJson('/api/pages/'.$pageId)
            ->assertNoContent();

        $this->assertDatabaseMissing('pages', ['id' => $pageId]);

        $this->withHeaders($headers)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
