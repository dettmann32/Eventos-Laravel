<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Post;
use App\Models\User;

class AsAdminRouteTest extends TestCase
{
    use RefreshDatabase;
    public function test_update_post_requires_admin_authentication(): void
    {
        $response = $this->putJson('/api/posts/1', [
            'title' => 'Updated Title',
            'content' => 'Updated content.',
        ]);

        $response->assertStatus(401);
    }

   
    public function test_update_posts_another_admin_authenticated(): void
    {
        $adminUser = User::factory()->create([
            'role' => 'admin',
        ]);

        $post = Post::factory()->create();

        $response = $this->actingAs($adminUser, 'sanctum')->putJson('/api/posts/' . $post->id, [
            'title' => 'Admin Updated Title',
            'body' => 'Admin updated content.',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Admin Updated Title',
        ]);
    }

    
     public function test_delete_post_requires_admin_authentication(): void
    {
        $response = $this->deleteJson('/api/posts/1');

        $response->assertStatus(401);
    }


    public function test_no_admin_cannot_delete_post(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $post = Post::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->deleteJson('/api/posts/' . $post->id);

        $response->assertStatus(403);
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }
}
