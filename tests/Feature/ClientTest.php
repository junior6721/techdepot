<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_clients_index_is_accessible(): void
    {
        $user = User::factory()->technicien()->create();
        $response = $this->actingAs($user)->get('/clients');
        $response->assertStatus(200);
    }

    public function test_client_can_be_created(): void
    {
        $user = User::factory()->technicien()->create();
        $response = $this->actingAs($user)->post('/clients', [
            'name' => 'Jean Dupont',
            'phone' => '+225 07 08 09 10',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('clients', ['name' => 'Jean Dupont']);
    }

    public function test_client_requires_name_and_phone(): void
    {
        $user = User::factory()->technicien()->create();
        $response = $this->actingAs($user)->post('/clients', []);
        $response->assertSessionHasErrors(['name', 'phone']);
    }

    public function test_client_can_be_deleted(): void
    {
        $user = User::factory()->technicien()->create();
        $client = Client::factory()->create();
        $response = $this->actingAs($user)->delete("/clients/{$client->id}");
        $response->assertRedirect();
    }
}
