<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Services\FeeCalculationService;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function show(FeePayment $payment, FeeCalculationService $service): View
    {
        $payment->load(['student', 'collector', 'feeStructure']);

        $summary = $service->summary($payment->student);

        return view('receipts.show', compact('payment', 'summary'));
    }
}
