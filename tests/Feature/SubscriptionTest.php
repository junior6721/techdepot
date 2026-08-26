<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscription_index_page(): void
    {
        $user = User::factory()->technicien()->create();
        $response = $this->actingAs($user)->get('/subscription');
        $response->assertStatus(200);
    }

    public function test_subscription_model_is_active(): void
    {
        $user = User::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'status' => 'active',
            'ends_at' => Carbon::now()->addDays(30),
        ]);
        $this->assertTrue($subscription->isActive());
    }

    public function test_subscription_model_is_expired(): void
    {
        $user = User::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'status' => 'expired',
            'ends_at' => Carbon::now()->subDays(5),
        ]);
        $this->assertFalse($subscription->isActive());
    }

    public function test_subscription_model_days_remaining(): void
    {
        $user = User::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'status' => 'active',
            'ends_at' => Carbon::now()->addDays(30),
        ]);
        $this->assertEquals(30, $subscription->daysRemaining());
    }

    public function test_subscription_model_is_expiring_soon(): void
    {
        $user = User::factory()->create();
        $subscription = Subscription::factory()->create([
            'user_id' => $user->id,
            'status' => 'active',
            'ends_at' => Carbon::now()->addDays(5),
        ]);
        $this->assertTrue($subscription->isExpiringSoon());
    }
}
