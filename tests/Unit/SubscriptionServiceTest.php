<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SubscriptionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_subscription(): void
    {
        $user = User::factory()->create();
        $service = new SubscriptionService();
        $subscription = $service->createSubscription($user);
        $this->assertNotNull($subscription);
        $this->assertEquals($user->id, $subscription->user_id);
    }

    public function test_can_activate_subscription(): void
    {
        $user = User::factory()->create();
        $service = new SubscriptionService();
        $subscription = $service->createSubscription($user);
        $service->activateSubscription($subscription);
        $this->assertTrue($subscription->fresh()->isActive());
    }
}
