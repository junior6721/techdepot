<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_accessible(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/profile');
        $response->assertStatus(200);
    }

    public function test_profile_can_be_updated(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Updated Name',
            'email' => $user->email,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['name' => 'Updated Name']);
    }

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->put('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $response->assertRedirect();
    }
}
