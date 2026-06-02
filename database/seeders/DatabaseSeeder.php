<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create User
        $user = User::factory()->create([
            'name' => 'Admin Berita',
            'email' => 'admin@berita.com',
        ]);

        // 2. Create Category
        $category = Category::create([
            'name' => 'Teknologi',
            'slug' => 'teknologi',
        ]);

        // 3. Create Article using Relationship
        $user->articles()->create([
            'category_id' => $category->id,
            'title' => 'Laravel 12 Dirilis!',
            'slug' => Str::slug('Laravel 12 Dirilis!'),
            'content' => 'Ini adalah konten berita tentang perilisan Laravel 12 yang sangat keren.',
        ]);
    }
}