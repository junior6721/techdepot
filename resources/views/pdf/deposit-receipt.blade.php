<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recu de Depot - {{ $deposit->reference }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', 'Helvetica', sans-serif;
            font-size: 12px;
            color: #1e293b;
            line-height: 1.5;
            background: #ffffff;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 15mm;
            margin: 0 auto;
        }
        .header {
            background: #1e293b;
            color: #ffffff;
            padding: 15px 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
        }
        .accent-bar {
            height: 4px;
            background: #2563eb;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .info-table td {
            padding: 6px 10px;
            vertical-align: top;
        }
        .info-label {
            font-weight: 600;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            width: 130px;
        }
        .info-value {
            font-weight: 500;
            color: #1e293b;
        }
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-top: 20px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e2e8f0;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-progress {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge-completed {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-delivered {
            background: #e0e7ff;
            color: #3730a3;
        }
        .conditions-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .conditions-grid td {
            padding: 6px 10px;
            border: 1px solid #e2e8f0;
        }
        .conditions-grid td.label {
            font-weight: 600;
            color: #64748b;
            background: #f8fafc;
            width: 50%;
        }
        .conditions-grid td.value {
            color: #1e293b;
        }
        .accessories-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .accessories-table th {
            background: #f1f5f9;
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
        }
        .accessories-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
        .empty-state {
            color: #94a3b8;
            font-style: italic;
            font-size: 11px;
            padding: 8px 10px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>RECUE DE DEPOT</h1>
        </div>
        <div class="accent-bar"></div>

        <table class="info-table">
            <tr>
                <td style="width:50%;">
                    <table style="width:100%; border-collapse:collapse;">
                        <tr>
                            <td class="info-label">Ref</td>
                            <td class="info-value">{{ $deposit->reference }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Client</td>
                            <td class="info-value">{{ $deposit->client->name }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Telephone</td>
                            <td class="info-value">{{ $deposit->client->phone }}</td>
                        </tr>
                    </table>
                </td>
                <td style="width:50%;">
                    <table style="width:100%; border-collapse:collapse;">
                        <tr>
                            <td class="info-label">Appareil</td>
                            <td class="info-value">{{ $deposit->device->brand }} {{ $deposit->device->model }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">N de serie</td>
                            <td class="info-value">{{ $deposit->device->serial_number }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Date de depot</td>
                            <td class="info-value">{{ $deposit->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="section-title">Statut</div>
        <div>
            @if($deposit->status === 'en_attente')
                <span class="badge badge-pending">En attente</span>
            @elseif($deposit->status === 'en_cours')
                <span class="badge badge-progress">En cours</span>
            @elseif($deposit->status === 'termine')
                <span class="badge badge-completed">Termine</span>
            @elseif($deposit->status === 'livre')
                <span class="badge badge-delivered">Livre</span>
            @else
                <span class="badge">{{ $deposit->status }}</span>
            @endif
        </div>

        @if(isset($deposit->deviceCondition) && $deposit->deviceCondition)
            <div class="section-title">Etat de l'appareil</div>
            <table class="conditions-grid">
                <tr>
                    <td class="label">Ecran</td>
                    <td class="value">{{ $deposit->deviceCondition->screen ?? '-' }}</td>
                    <td class="label">Batterie</td>
                    <td class="value">{{ $deposit->deviceCondition->battery ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Boitier</td>
                    <td class="value">{{ $deposit->deviceCondition->casing ?? '-' }}</td>
                    <td class="label">Buttons</td>
                    <td class="value">{{ $deposit->deviceCondition->buttons ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Connecteur</td>
                    <td class="value">{{ $deposit->deviceCondition->charging_port ?? '-' }}</td>
                    <td class="label">Camera</td>
                    <td class="value">{{ $deposit->deviceCondition->camera ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Wifi</td>
                    <td class="value">{{ $deposit->deviceCondition->wifi ?? '-' }}</td>
                    <td class="label">Son</td>
                    <td class="value">{{ $deposit->deviceCondition->speaker ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Vibrations</td>
                    <td class="value">{{ $deposit->deviceCondition->vibration ?? '-' }}</td>
                    <td class="label">Sim</td>
                    <td class="value">{{ $deposit->deviceCondition->sim ?? '-' }}</td>
                </tr>
            </table>
        @endif

        <div class="section-title">Accessoires deposes</div>
        @if(isset($deposit->depositAccessories) && $deposit->depositAccessories->count())
            <table class="accessories-table">
                <thead>
                    <tr>
                        <th>Designation</th>
                        <th>Quantite</th>
                        <th>Remarques</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deposit->depositAccessories as $accessory)
                        <tr>
                            <td>{{ $accessory->name }}</td>
                            <td>{{ $accessory->quantity }}</td>
                            <td>{{ $accessory->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="empty-state">Aucun accessoire depose.</p>
        @endif

        <div class="footer">
            TechDepot - La tracabilite simplifiee
        </div>
    </div>
</body>
</html>
