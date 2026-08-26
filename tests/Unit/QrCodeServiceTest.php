<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Deposit;
use App\Services\QrCodeService;

class QrCodeServiceTest extends TestCase
{
    public function test_generates_valid_url(): void
    {
        $service = new QrCodeService();
        $url = $service->generateUrl('https://example.com/test');
        $this->assertStringStartsWith('https://', $url);
    }

    public function test_generates_for_deposit(): void
    {
        $service = new QrCodeService();
        $deposit = Deposit::factory()->create(['reference' => 'DEP-2026-000001']);
        $url = $service->generateForDeposit($deposit);
        $this->assertIsString($url);
        $this->assertStringStartsWith('https://', $url);
    }
}
