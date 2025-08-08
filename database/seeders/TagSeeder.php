<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run()
    {
        $tags = [
            'PHP', 'Laravel', 'JavaScript', 'Vue.js', 'React', 'Node.js',
            'MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'Docker', 'AWS',
            'Git', 'GitHub', 'CSS', 'HTML', 'Bootstrap', 'TailwindCSS',
            'API', 'REST', 'GraphQL', 'Testing', 'Security', 'Performance',
            'SEO', 'Responsive', 'Mobile', 'Backend', 'Frontend', 'Fullstack'
        ];

        foreach ($tags as $tagName) {
            Tag::create([
                'name' => $tagName,
                'slug' => Str::slug($tagName),
            ]);
        }
    }
}
