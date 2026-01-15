<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Post;
use App\Models\User;

class AsUserRouteTest extends TestCase
{
   use RefreshDatabase;

    public function test_if_list_posts_returns_correct_data(): void
    {
        Post::factory()->count(3)->create();
        $response = $this->get('/api/user/posts');

        $response->assertStatus(200);
    }

    public function test_if_show_post_returns_correct_data(): void
    {
        $post = Post::factory()->create();
        $response = $this->get('/api/user/posts/' . $post->id);

        $response->assertStatus(200);
    }

    public function test_if_show_post_returns_correct_data_not_found(): void
    {
        $response = $this->get('/api/user/posts/999');

        $response->assertStatus(404);
    }

    public function test_if_store_post_requires_authentication(): void
    {
        $response = $this->postJson('/api/user/posts', [
            'title' => 'Test Post',
            'content' => 'This is a test post content.',
        ]);

        $response->assertStatus(401);
    }

    public function test_if_store_post_with_authentication(): void
    {
        $user = User::factory()->create();
        

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/user/posts', [
            'title' => 'Test Post',
            'body' => 'This is a test post content.',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('posts', [
            'title' => 'Test Post',
            'body' => 'This is a test post content.',
        ]);
    }

    public function test_if_store_post_validation_fails(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/user/posts', [
            'title' => '',
            'body' => '',
        ]);

        $response->assertStatus(422);
    }

    public function test_if_show_own_posts_with_authentication(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(2)->create(['user_id' => $user->id]);
        Post::factory()->count(2)->create(); // Posts by other users

        $response = $this->actingAs($user, 'sanctum')->get('/api/user/ownposts');

        $response->assertStatus(200);
        $responseData = $response->json();
        $this->assertCount(2, $responseData['posts']['data']);
    }

    public function test_if_show_own_posts_requires_authentication(): void
    {
        $response = $this->getJson('/api/user/ownposts');

        $response->assertStatus(401);
    }

    public function test_if_user_can_update_own_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/user/ownposts/' . $post->id, [
            'title' => 'Updated Title',
            'body' => 'Updated body content.',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated Title',
            'body' => 'Updated body content.',
        ]);
    }

    public function test_if_user_cannot_update_others_post(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user, 'sanctum')->putJson('/api/user/ownposts/' . $post->id, [
            'title' => 'Updated Title',
            'body' => 'Updated body content.',
        ]);

        $response->assertStatus(403);
    }

    public function test_if_user_cannot_update_post_without_authentication(): void
    {
        $post = Post::factory()->create();

        $response = $this->putJson('/api/user/ownposts/' . $post->id, [
            'title' => 'Updated Title',
            'body' => 'Updated body content.',
        ]);

        $response->assertStatus(401);
    }

    public function test_if_user_can_delete_own_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson('/api/user/ownposts/' . $post->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_if_user_cannot_delete_others_post(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user, 'sanctum')->deleteJson('/api/user/ownposts/' . $post->id);

        $response->assertStatus(403);
    }

}
