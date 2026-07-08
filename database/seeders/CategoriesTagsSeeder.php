<?php

namespace Database\Seeders;
use App\Models\Category;
use App\Models\Tag;

class CategoriesTagsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Programming', 'Design', 'Marketing', 'Data Science'];
        foreach ($categories as $category) {
            Category::create(['name' => $category, 'slug' => strtolower(str_replace(' ', '-', $category))]);
        }

        $tags = ['Python', 'Laravel', 'React', 'AI', 'UI/UX'];
        foreach ($tags as $tag) {
            Tag::create(['name' => $tag, 'slug' => strtolower($tag)]);
        }
    }
}
