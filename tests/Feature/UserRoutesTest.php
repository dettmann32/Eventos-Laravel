<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_users_requires_admin_authentication(): void
    {
        $response = $this->getJson('/api/users');

        $response->assertStatus(401);
    }

    public function test_get_users_as_admin_authenticated(): void
    {
        $adminUser = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($adminUser, 'sanctum')->getJson('/api/users');

        $response->assertStatus(200);
    }

    public function test_get_user_requires_authentication(): void
    {
        $response = $this->getJson('/api/users/1');

        $response->assertStatus(401);
    }

    public function test_get_user_as_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/users/' . $user->id);

        $response->assertStatus(200);
    }


    public function test_user_registration(): void
    {
        $response = $this->postJson('/api/users', [
            'name' => 'Test User',
            'email' => 'test@email.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $response->assertStatus(201);
    }

    public function test_wrong_user_registration(): void
    {
        $response = $this->postJson('/api/users', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => 'short',
        ]);
        $response->assertStatus(422);
    }

    public function test_update_user_requires_admin_authentication(): void
    {
        $response = $this->putJson('/api/users/1', [
            'name' => 'Updated Name',
        ]);

        $response->assertStatus(401);
    }

    public function test_update_user_as_admin_authenticated(): void
    {
        $adminUser = User::factory()->create([
            'role' => 'admin',
        ]);

        $userToUpdate = User::factory()->create();

        $response = $this->actingAs($adminUser, 'sanctum')->putJson('/api/users/' . $userToUpdate->id, [
            'name' => 'Admin Updated Name',
            'email' => 'email@example.com',
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'id' => $userToUpdate->id,
            'name' => 'Admin Updated Name',
        ]);
    }


    public function test_update_with_wrong_data_fails(): void
    {
        $adminUser = User::factory()->create([
            'role' => 'admin',
        ]);

        $userToUpdate = User::factory()->create();

        $response = $this->actingAs($adminUser, 'sanctum')->putJson('/api/users/' . $userToUpdate->id, [
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(422);
    }


    public function test_delete_user_requires_admin_authentication(): void
    {
        $response = $this->deleteJson('/api/users/1');

        $response->assertStatus(401);
    }


    public function test_delete_user_as_admin_authenticated(): void
    {
        $adminUser = User::factory()->create([
            'role' => 'admin',
        ]);

        $userToDelete = User::factory()->create();

        $response = $this->actingAs($adminUser, 'sanctum')->deleteJson('/api/users/' . $userToDelete->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('users', [
            'id' => $userToDelete->id,
        ]);
    }

    
}
