<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')],
        );

        $pages = [
            [
                'title' => 'About Us',
                'slug' => 'about-us',
                'seo_title' => 'About Sunrise Coffee — Roasted Fresh Since 2019',
                'meta_description' => 'Meet the team behind Sunrise Coffee and learn how we roast fresh Cambodian coffee every morning in Phnom Penh.',
                'content' => "Sunrise Coffee started in 2019 with one small cart near the riverside in Phnom Penh. Today we serve hundreds of happy customers every week.\n\nOur team of five roasts beans in small batches every morning, so every cup you drink is as fresh as possible.",
                'is_published' => true,
            ],
            [
                'title' => 'Our Menu',
                'slug' => 'our-menu',
                'seo_title' => 'Coffee Menu — Espresso, Iced Latte & Khmer Coffee',
                'meta_description' => 'Browse our menu of espresso drinks, iced lattes and traditional Khmer coffee, roasted in-house every morning.',
                'content' => "Espresso — 2.00 USD\nAmericano — 2.25 USD\nIced Latte — 2.75 USD\nKhmer Coffee (iced, sweet) — 2.50 USD\n\nEvery drink can be made with oat milk for 0.50 USD extra.",
                'is_published' => true,
            ],
            [
                'title' => 'Our Coffee Story',
                'slug' => 'our-coffee-story',
                'seo_title' => 'From Mondulkiri Farms to Your Cup — Our Coffee Story',
                'meta_description' => 'Follow our beans from small farms in Mondulkiri province to the cup you drink at Sunrise Coffee.',
                'content' => "Our beans come from small farms in Mondulkiri province, where families grow and hand-pick the coffee. We buy directly from them, pay a fair price, and roast the beans ourselves.\n\nThat is why our coffee tastes different from the coffee you buy in the supermarket.",
                'is_published' => true,
            ],
            [
                'title' => 'Secret Menu Preview',
                'slug' => 'secret-menu',
                'seo_title' => null,
                'meta_description' => null,
                'content' => 'This draft page is not visible on the public site and does not appear in the sitemap. Publish it to see it online.',
                'is_published' => false,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
