<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Restitution;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class PdfController extends Controller
{
    public function paymentReceipt(Request $request): View
    {
        $paymentId = $request->query('payment_id');

        if (!$paymentId) {
            return abort(404);
        }

        $payment = \App\Models\Payment::findOrFail($paymentId);
        $deposit = $payment->deposit;

        return view('pdf.payment-receipt', compact('payment', 'deposit'));
    }

    public function depositReceipt(Deposit $deposit): View
    {
        return view('pdf.deposit-receipt', compact('deposit'));
    }

    public function restitutionReceipt(Restitution $restitution): View
    {
        return view('pdf.restitution-receipt', compact('restitution'));
    }

    public function restitutionDownload(Restitution $restitution): Response
    {
        $restitution->load(['deposit.client', 'deposit.device', 'deposit.repairs.interventions', 'returnedBy', 'signature']);

        $html = view('pdf.restitution-receipt', compact('restitution'))->render();

        $pdf = DomPDF::loadHtml($html)
            ->setPaper('a4')
            ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        $filename = 'bon-sortie-' . ($restitution->deposit->depot_number ?? $restitution->id) . '.pdf';

        return $pdf->download($filename);
    }
}