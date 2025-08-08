<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Technology',
                'description' => 'Latest news and updates about technology, gadgets, and innovation.',
                'is_active' => true,
            ],
            [
                'name' => 'Programming',
                'description' => 'Web development, mobile apps, and programming tutorials.',
                'is_active' => true,
            ],
            [
                'name' => 'Laravel',
                'description' => 'Laravel framework tutorials, tips, and best practices.',
                'is_active' => true,
            ],
            [
                'name' => 'Web Development',
                'description' => 'Frontend and backend web development articles.',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile Apps',
                'description' => 'Mobile application development for iOS and Android.',
                'is_active' => true,
            ],
            [
                'name' => 'Database',
                'description' => 'Database design, optimization, and management tips.',
                'is_active' => true,
            ],
            [
                'name' => 'DevOps',
                'description' => 'Deployment, server management, and DevOps practices.',
                'is_active' => true,
            ],
            [
                'name' => 'Tutorials',
                'description' => 'Step-by-step tutorials and how-to guides.',
                'is_active' => true,
            ],
            [
                'name' => 'News',
                'description' => 'Latest news and updates from the tech world.',
                'is_active' => true,
            ],
            [
                'name' => 'Tips & Tricks',
                'description' => 'Useful tips and tricks for developers.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => $category['is_active'],
            ]);
        }
    }
}
