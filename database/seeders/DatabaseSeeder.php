<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use App\Models\Profile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create User Endriend
        $user = User::create([
            'name' => 'Endriend',
            'email' => 'admin@berita.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Create Profile for Endriend
        Profile::create([
            'user_id' => $user->id,
            'bio' => 'Halo, saya Endriend. Selamat datang di portal berita saya.',
            'phone' => '08123456789',
            'avatar' => 'avatars/endriend.jpg',
        ]);

        // 3. Create Category
        $category = Category::create([
            'name' => 'Teknologi',
            'slug' => 'teknologi',
        ]);

        // 4. Create Article using Relationship
        $user->articles()->create([
            'category_id' => $category->id,
            'title' => 'Laravel 12 Dirilis!',
            'slug' => Str::slug('Laravel 12 Dirilis!') . '-' . time(),
            'content' => 'Ini adalah konten berita tentang perilisan Laravel 12 yang sangat keren.',
        ]);
    }
}