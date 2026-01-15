<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            'title' => 'First Post',
            'body' => 'This is the body of the first post.',
            'user_id' => 1
        ]);

        Post::create([
            'title' => 'Second Post',
            'body' => 'This is the body of the second post.',
            'user_id' => 1
        ]);

        Post::create([
            'title' => 'Third Post',
            'body' => 'This is the body of the third post.',
            'user_id' => 1
        ]);
    }
}
