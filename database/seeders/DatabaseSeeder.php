<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@supivaa.com',
            'password' => Hash::make('password@123'),
        ]);

        // Create Home Page
        $homePage = Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'meta_title' => 'Welcome to Our Company',
            'meta_description' => 'Discover our innovative solutions',
            'is_published' => true,
            'order' => 1,
        ]);

        // Create Hero Section for Home
        $heroSection = Section::create([
            'page_id' => $homePage->id,
            'name' => 'Hero Section',
            'type' => 'hero',
            'content' => [
                'headline' => 'Transform Your Business',
                'subheadline' => 'Innovative solutions for modern challenges',
                'background_image' => '/images/hero-bg.jpg',
            ],
            'order' => 1,
            'is_active' => true,
        ]);

        // Create Features Section
        $featuresSection = Section::create([
            'page_id' => $homePage->id,
            'name' => 'Features',
            'type' => 'card_grid',
            'content' => [
                'title' => 'Our Services',
                'subtitle' => 'What we offer',
            ],
            'order' => 2,
            'is_active' => true,
        ]);

        // Add Feature Items
        SectionItem::create([
            'section_id' => $featuresSection->id,
            'title' => 'Consulting',
            'description' => 'Expert advice for your business',
            'image_url' => '/images/consulting.jpg',
            'order' => 1,
        ]);

        SectionItem::create([
            'section_id' => $featuresSection->id,
            'title' => 'Development',
            'description' => 'Custom software solutions',
            'image_url' => '/images/development.jpg',
            'order' => 2,
        ]);

        // Create What We Do Page
        $whatWeDoPage = Page::create([
            'title' => 'What We Do',
            'slug' => 'what-we-do',
            'meta_title' => 'Our Services and Solutions',
            'meta_description' => 'Learn about our comprehensive service offerings',
            'is_published' => true,
            'order' => 2,
        ]);

        // Create Who We Are Page
        $whoWeArePage = Page::create([
            'title' => 'Who We Are',
            'slug' => 'who-we-are',
            'meta_title' => 'About Our Company',
            'meta_description' => 'Meet our team and learn our story',
            'is_published' => true,
            'order' => 3,
        ]);

        // Create Settings
        Setting::set('site_name', 'Supivaa Group Ltd', 'text', 'general');
        Setting::set('contact_email', 'info@supivaa.com', 'text', 'general');
        Setting::set('google_analytics_id', '', 'text', 'analytics');
        Setting::set('footer_text', '© 2025 Supivaa. All rights reserved.', 'text', 'general');
    }
}