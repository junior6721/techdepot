<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bon de sortie — {{ $restitution->deposit->depot_number ?? 'TechDepot' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #1a1a1a; line-height: 1.5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }

        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1e3a8a; padding-bottom: 16px; margin-bottom: 20px; }
        .header-left h1 { font-size: 22px; color: #1e3a8a; font-weight: 700; }
        .header-left p { font-size: 10px; color: #666; }
        .header-right { text-align: right; }
        .header-right .ref { font-size: 14px; font-weight: 700; color: #1e3a8a; }
        .header-right .date { font-size: 11px; color: #666; }

        .section { margin-bottom: 20px; }
        .section-title { font-size: 13px; font-weight: 700; color: #1e3a8a; border-bottom: 1px solid #c5c5d3; padding-bottom: 4px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.05em; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .info-item { display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid #f0f0f0; }
        .info-label { color: #666; font-size: 11px; }
        .info-value { font-weight: 600; color: #1a1a1a; font-size: 11px; }

        .condition-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .condition-item { display: flex; align-items: center; gap: 8px; padding: 6px 10px; border: 1px solid #e5e7eb; border-radius: 4px; }
        .condition-check { width: 14px; height: 14px; border: 2px solid #1e3a8a; border-radius: 3px; display: inline-block; }
        .condition-check.checked { background: #1e3a8a; position: relative; }
        .condition-check.checked::after { content: '✓'; color: white; font-size: 10px; position: absolute; top: -1px; left: 2px; }

        .cost-box { background: #f0f5ff; border: 1px solid #1e3a8a; border-radius: 6px; padding: 12px 16px; text-align: center; }
        .cost-box .amount { font-size: 20px; font-weight: 700; color: #1e3a8a; }
        .cost-box .label { font-size: 10px; color: #666; text-transform: uppercase; }

        .signature-section { margin-top: 24px; border-top: 1px solid #c5c5d3; padding-top: 16px; }
        .signature-box { border: 1px solid #c5c5d3; border-radius: 6px; padding: 10px; min-height: 80px; margin-top: 8px; text-align: center; }
        .signature-box img { max-height: 60px; }
        .signature-line { display: flex; justify-content: space-between; margin-top: 40px; }
        .signature-line div { width: 45%; border-top: 1px solid #1a1a1a; padding-top: 4px; text-align: center; font-size: 10px; color: #666; }

        .qr-section { text-align: center; margin-top: 20px; padding: 12px; border: 1px solid #c5c5d3; border-radius: 6px; }
        .qr-section img { width: 80px; height: 80px; }
        .qr-section p { font-size: 9px; color: #666; margin-top: 4px; }

        .footer { margin-top: 24px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #e5e7eb; padding-top: 8px; }

        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .container { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="header">
            <div class="header-left">
                <h1>TechDepot</h1>
                <p>Gestion de réparations d'appareils</p>
                <p>Service Management Platform</p>
            </div>
            <div class="header-right">
                <div class="ref">{{ $restitution->deposit->depot_number ?? 'N/A' }}</div>
                <div class="date">{{ $restitution->restitution_date ? \Carbon\Carbon::parse($restitution->restitution_date)->format('d/m/Y à H:i') : now()->format('d/m/Y à H:i') }}</div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Informations client & appareil</div>
            <div class="info-grid">
                <div>
                    <div class="info-item"><span class="info-label">Client</span><span class="info-value">{{ $restitution->deposit->client->name ?? '—' }}</span></div>
                    <div class="info-item"><span class="info-label">Téléphone</span><span class="info-value">{{ $restitution->deposit->client->phone ?? '—' }}</span></div>
                    <div class="info-item"><span class="info-label">Email</span><span class="info-value">{{ $restitution->deposit->client->email ?? '—' }}</span></div>
                </div>
                <div>
                    <div class="info-item"><span class="info-label">Appareil</span><span class="info-value">{{ $restitution->deposit->device->brand ?? '' }} {{ $restitution->deposit->device->model ?? '—' }}</span></div>
                    <div class="info-item"><span class="info-label">Type</span><span class="info-value">{{ $restitution->deposit->device->type ?? '—' }}</span></div>
                    <div class="info-item"><span class="info-label">IMEI</span><span class="info-value">{{ $restitution->deposit->device->imei ?? '—' }}</span></div>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Résumé de la réparation</div>
            <div class="info-item"><span class="info-label">Problème déclaré</span><span class="info-value">{{ $restitution->deposit->probleme_declare ?? '—' }}</span></div>
            <div class="info-item"><span class="info-label">Diagnostic</span><span class="info-value">{{ $restitution->deposit->diagnostic_notes ?? '—' }}</span></div>
            @php
                $repair = $restitution->deposit->repairs->first();
            @endphp
            @if($repair && $repair->interventions->count() > 0)
            <div style="margin-top: 8px;">
                <span class="info-label">Interventions :</span>
                @foreach($repair->interventions as $intervention)
                <div style="padding-left: 12px; margin-top: 4px;">
                    <span class="info-value">• {{ $intervention->type }} : {{ Str::limit($intervention->description, 80) }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="section">
            <div class="section-title">État de restitution</div>
            <div class="condition-grid">
                <div class="condition-item">
                    <span class="condition-check {{ ($restitution->notes && str_contains($restitution->notes, 'visual:ok')) ? 'checked' : '' }}"></span>
                    <span>Inspection visuelle</span>
                </div>
                <div class="condition-item">
                    <span class="condition-check {{ ($restitution->notes && str_contains($restitution->notes, 'func:ok')) ? 'checked' : '' }}"></span>
                    <span>Vérification fonctionnelle</span>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="cost-box">
                <div class="label">Montant total</div>
                <div class="amount">{{ number_format($restitution->deposit->final_cost ?? $restitution->deposit->estimated_cost ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
        </div>

        @if($restitution->signature)
        <div class="signature-section">
            <div class="section-title">Signature du client</div>
            <div class="signature-box">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(storage_path('app/' . $restitution->signature->image_path))) }}" alt="Signature client">
            </div>
        </div>
        @endif

        <div class="qr-section">
            @php
                use chillerlan\QRCode\QRCode;
                use chillerlan\QRCode\QROptions;
                $qrUrl = url('/suivi?ref=' . ($restitution->deposit->depot_number ?? ''));
                $options = new QROptions([
                    'outputInterface' => \chillerlan\QRCode\Output\QRGdImagePNG::class,
                    'eccLevel' => \chillerlan\QRCode\Common\EccLevel::M,
                ]);
                $qrDataUri = (new QRCode($options))->render($qrUrl);
            @endphp
            <img src="{{ $qrDataUri }}" alt="QR Code">
            <p>Scannez pour suivre le statut de votre réparation</p>
            <p style="font-family: monospace; font-size: 10px; color: #1e3a8a; margin-top: 2px;">{{ $qrUrl }}</p>
        </div>

        <div class="signature-line">
            <div>Signature du technicien</div>
            <div>Signature du client</div>
        </div>

        <div class="footer">
            <p>TechDepot — Bon de sortie généré le {{ now()->format('d/m/Y à H:i') }}</p>
            <p>Ce document atteste de la restitution de l'appareil en bon état de fonctionnement.</p>
        </div>

    </div>
</body>
</html>
