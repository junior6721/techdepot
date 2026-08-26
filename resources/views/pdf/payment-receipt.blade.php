<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recu de Paiement - #{{ $payment->id }}</title>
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
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        .payment-table tr {
            border-bottom: 1px solid #e2e8f0;
        }
        .payment-table td {
            padding: 10px 12px;
            vertical-align: middle;
        }
        .payment-table td.label {
            font-weight: 600;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            width: 160px;
            background: #f8fafc;
        }
        .payment-table td.value {
            font-weight: 500;
            color: #1e293b;
        }
        .amount-row td {
            border-bottom: 2px solid #2563eb;
            padding: 14px 12px;
        }
        .amount-row td.value {
            font-size: 18px;
            font-weight: 700;
            color: #2563eb;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-paid {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-failed {
            background: #fee2e2;
            color: #991b1b;
        }
        .badge-refunded {
            background: #e0e7ff;
            color: #3730a3;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>RECUE DE PAIEMENT</h1>
        </div>
        <div class="accent-bar"></div>

        <table class="payment-table">
            <tr>
                <td class="label">Ref</td>
                <td class="value">#{{ $payment->id }}</td>
            </tr>
            <tr>
                <td class="label">Depot ref</td>
                <td class="value">{{ $deposit->reference }}</td>
            </tr>
            <tr>
                <td class="label">Client</td>
                <td class="value">{{ $deposit->client->name }}</td>
            </tr>
            <tr class="amount-row">
                <td class="label">Montant</td>
                <td class="value">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td class="label">Methode</td>
                <td class="value">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</td>
            </tr>
            <tr>
                <td class="label">Date</td>
                <td class="value">{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Statut</td>
                <td class="value">
                    @if($payment->status === 'paye')
                        <span class="badge badge-paid">Paye</span>
                    @elseif($payment->status === 'en_attente')
                        <span class="badge badge-pending">En attente</span>
                    @elseif($payment->status === 'echoue')
                        <span class="badge badge-failed">Echoue</span>
                    @elseif($payment->status === 'rembourse')
                        <span class="badge badge-refunded">Rembourse</span>
                    @else
                        <span class="badge">{{ $payment->status }}</span>
                    @endif
                </td>
            </tr>
            @if($payment->notes)
                <tr>
                    <td class="label">Notes</td>
                    <td class="value">{{ $payment->notes }}</td>
                </tr>
            @endif
        </table>

        <div class="footer">
            TechDepot - La tracabilite simplifiee
        </div>
    </div>
</body>
</html>
