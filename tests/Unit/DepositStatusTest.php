<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Enums\DepositStatus;

class DepositStatusTest extends TestCase
{
    public function test_deposit_has_all_statuses(): void
    {
        $statuses = [
            'depose', 'a_diagnostiquer', 'diagnostic', 'en_reparation',
            'pret_a_recuperer', 'reparation_terminee', 'devis_en_attente',
            'restitution_en_cours', 'restitue', 'annule',
        ];
        foreach ($statuses as $status) {
            $this->assertTrue(
                in_array($status, array_column(DepositStatus::cases(), 'value')),
                "Status {$status} not found in DepositStatus enum"
            );
        }
    }

    public function test_deposit_status_has_labels(): void
    {
        foreach (DepositStatus::cases() as $status) {
            $this->assertNotEmpty($status->label());
        }
    }
}
