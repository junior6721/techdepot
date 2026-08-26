<?php

namespace App\Services;

use App\Models\Deposit;
use Illuminate\Support\Facades\URL;

class QrCodeService
{
    protected string $baseUrl = 'https://api.qrserver.com/v1/create-qr-code/';

    public function generateUrl(string $data, int $size = 200): string
    {
        return $this->baseUrl . '?' . http_build_query([
            'size' => "{$size}x{$size}",
            'data' => $data,
        ]);
    }

    public function generateForDeposit(Deposit $deposit): string
    {
        $trackingUrl = URL::route('deposits.show', $deposit);
        $data = json_encode([
            'reference' => $deposit->reference,
            'tracking_url' => $trackingUrl,
        ]);

        return $this->generateUrl($data);
    }
}
