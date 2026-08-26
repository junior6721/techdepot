<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Deposit;
use App\Models\Client;
use App\Models\User;
use App\Models\Device;
use App\Enums\DepositStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DepositTest extends TestCase
{
    use RefreshDatabase;

    public function test_deposits_index_page_is_accessible(): void
    {
        $user = User::factory()->technicien()->create();
        $response = $this->actingAs($user)->get('/deposits');
        $response->assertStatus(200);
    }

    public function test_deposits_can_be_created(): void
    {
        $user = User::factory()->technicien()->create();
        $client = Client::factory()->create();
        $device = Device::factory()->create(['client_id' => $client->id]);
        $response = $this->actingAs($user)->post('/deposits', [
            'client_id' => $client->id,
            'device_id' => $device->id,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseCount('deposits', 1);
    }

    public function test_deposits_show_page_works(): void
    {
        $user = User::factory()->technicien()->create();
        $deposit = Deposit::factory()->create(['user_id' => $user->id]);
        $response = $this->actingAs($user)->get("/deposits/{$deposit->id}");
        $response->assertStatus(200);
    }

    public function test_deposits_can_be_deleted(): void
    {
        $user = User::factory()->technicien()->create();
        $deposit = Deposit::factory()->create(['user_id' => $user->id]);
        $response = $this->actingAs($user)->delete("/deposits/{$deposit->id}");
        $response->assertRedirect();
    }

    public function test_deposits_status_can_be_changed(): void
    {
        $user = User::factory()->technicien()->create();
        $deposit = Deposit::factory()->create(['user_id' => $user->id]);
        $response = $this->actingAs($user)->post("/deposits/{$deposit->id}/status", [
            'status' => 'en_reparation',
        ]);
        $response->assertRedirect();
    }
}
