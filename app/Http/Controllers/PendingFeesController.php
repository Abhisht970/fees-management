<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\FeeCalculationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendingFeesController extends Controller
{
    public function __invoke(Request $request, FeeCalculationService $service): View
    {
        $rows = $service->studentTotals();

        $rows = $rows->map(function ($row) {
            $netPayable = (float) $row->total_fees - (float) $row->discount - (float) $row->adjustments;
            $pending = round($netPayable - (float) $row->paid, 2);
            $row->pending = $pending;
            $row->net_payable = round($netPayable, 2);

            if ((float) $row->paid <= 0) {
                $row->row_status = 'unpaid';
            } elseif ($pending <= 0.01 && (float) $row->paid > $netPayable) {
                $row->row_status = 'overpaid';
            } elseif (abs($pending) < 0.01) {
                $row->row_status = 'paid';
            } else {
                $row->row_status = 'partial';
            }

            return $row;
        });

        $filter = $request->string('filter')->trim()->toString();
        $class = $request->string('class')->trim()->toString();
        $search = $request->string('q')->trim()->toString();

        $filtered = $rows->filter(function ($row) use ($filter, $class, $search) {
            if ($class !== '' && $row->class_name !== $class) {
                return false;
            }

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower(($row->name ?? '').' '.($row->admission_no ?? ''));
                if (! str_contains($haystack, $needle)) {
                    return false;
                }
            }

            return match ($filter) {
                'pending' => $row->pending > 0.01,
                'paid' => abs($row->pending) < 0.01 && (float) $row->paid > 0,
                'partial' => $row->row_status === 'partial',
                'unpaid' => $row->row_status === 'unpaid',
                default => true,
            };
        })->sortByDesc('pending')->values();

        $classes = Student::query()
            ->select('class_name')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $totals = [
            'count' => $filtered->count(),
            'pending' => round((float) $filtered->sum('pending'), 2),
            'paid' => round((float) $filtered->sum('paid'), 2),
        ];

        return view('pending.index', [
            'rows' => $filtered,
            'classes' => $classes,
            'filter' => $filter,
            'class' => $class,
            'search' => $search,
            'totals' => $totals,
        ]);
    }
}
