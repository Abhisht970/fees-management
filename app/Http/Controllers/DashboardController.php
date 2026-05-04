<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Services\FeeCalculationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, FeeCalculationService $service): View
    {
        $metrics = $service->dashboardMetrics();

        $recentPayments = FeePayment::query()
            ->with(['student:id,name,class_name,section'])
            ->where('status', 'posted')
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard', [
            'metrics' => $metrics,
            'recentPayments' => $recentPayments,
        ]);
    }
}
