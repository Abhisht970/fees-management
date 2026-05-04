<?php

namespace App\Services;

use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Student;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Centralised fee maths so we have one place that controls
 * total / paid / pending / status calculations.
 */
class FeeCalculationService
{
    public function __construct(private readonly bool $allowOverpayment = true)
    {
    }

    public function totalFees(Student $student): float
    {
        return (float) $student->feeStructures()
            ->where('status', 'active')
            ->sum('total_fees');
    }

    public function totalDiscount(Student $student): float
    {
        return (float) $student->feeStructures()
            ->where('status', 'active')
            ->sum('discount_amount');
    }

    public function totalAdjustments(Student $student): float
    {
        return (float) $student->feeAdjustments()->sum('amount');
    }

    public function totalPaid(Student $student): float
    {
        return (float) $student->feePayments()
            ->where('status', 'posted')
            ->sum('amount_paid');
    }

    public function pending(Student $student): float
    {
        $totalFees = $this->totalFees($student);
        $discount = $this->totalDiscount($student);
        $adjustments = $this->totalAdjustments($student);
        $paid = $this->totalPaid($student);

        $pending = $totalFees - $discount - $adjustments - $paid;

        return round($pending, 2);
    }

    public function status(Student $student): string
    {
        $pending = $this->pending($student);
        $paid = $this->totalPaid($student);
        $totalNetPayable = $this->totalFees($student) - $this->totalDiscount($student) - $this->totalAdjustments($student);

        if ($paid <= 0) {
            return 'unpaid';
        }

        if ($pending <= 0 && $paid > $totalNetPayable) {
            return 'overpaid';
        }

        if (abs($pending) < 0.01) {
            return 'paid';
        }

        return 'partial';
    }

    /**
     * @return array{
     *     total_fees: float,
     *     discount: float,
     *     adjustments: float,
     *     paid: float,
     *     pending: float,
     *     status: string,
     *     last_payment_date: ?string,
     * }
     */
    public function summary(Student $student): array
    {
        $lastPayment = $student->feePayments()
            ->where('status', 'posted')
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->first();

        return [
            'total_fees' => $this->totalFees($student),
            'discount' => $this->totalDiscount($student),
            'adjustments' => $this->totalAdjustments($student),
            'paid' => $this->totalPaid($student),
            'pending' => $this->pending($student),
            'status' => $this->status($student),
            'last_payment_date' => $lastPayment?->payment_date?->toDateString(),
        ];
    }

    /**
     * Validate a proposed payment amount against current pending balance.
     */
    public function validatePaymentAmount(Student $student, float $amount): ?string
    {
        if ($amount <= 0) {
            return 'Payment amount must be greater than zero.';
        }

        $pending = $this->pending($student);

        if (! $this->allowOverpayment && $amount > $pending + 0.01) {
            return sprintf(
                'Amount %.2f exceeds pending balance of %.2f.',
                $amount,
                max($pending, 0)
            );
        }

        return null;
    }

    /**
     * Aggregated dashboard metrics. Done in single DB queries to keep
     * the dashboard fast even with many students/payments.
     */
    public function dashboardMetrics(?CarbonInterface $today = null): array
    {
        $today ??= Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        $todayCollection = (float) FeePayment::query()
            ->where('status', 'posted')
            ->whereDate('payment_date', $today->toDateString())
            ->sum('amount_paid');

        $monthCollection = (float) FeePayment::query()
            ->where('status', 'posted')
            ->whereBetween('payment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->sum('amount_paid');

        $totalsByStudent = $this->studentTotals();

        $totalPending = 0.0;
        $studentsWithDues = 0;
        $studentsFullyPaid = 0;
        $studentsCount = 0;

        foreach ($totalsByStudent as $row) {
            $studentsCount++;
            $netPayable = (float) $row->total_fees - (float) $row->discount - (float) $row->adjustments;
            $pending = round($netPayable - (float) $row->paid, 2);

            if ($pending > 0.01) {
                $totalPending += $pending;
                $studentsWithDues++;
            } elseif ($netPayable > 0 && $pending <= 0.01) {
                $studentsFullyPaid++;
            }
        }

        return [
            'today_collection' => $todayCollection,
            'month_collection' => $monthCollection,
            'total_pending' => round($totalPending, 2),
            'students_with_dues' => $studentsWithDues,
            'students_fully_paid' => $studentsFullyPaid,
            'students_count' => $studentsCount,
        ];
    }

    /**
     * Returns one row per student with cumulative totals.
     * Used by dashboard + pending list to avoid N+1.
     */
    public function studentTotals(): Collection
    {
        return DB::query()->fromSub(function ($q) {
            $q->select('students.id as student_id', 'students.name', 'students.class_name', 'students.section', 'students.admission_no')
                ->selectSub(
                    'SELECT COALESCE(SUM(total_fees),0) FROM fee_structures WHERE fee_structures.student_id = students.id AND fee_structures.status = "active" AND fee_structures.deleted_at IS NULL',
                    'total_fees'
                )
                ->selectSub(
                    'SELECT COALESCE(SUM(discount_amount),0) FROM fee_structures WHERE fee_structures.student_id = students.id AND fee_structures.status = "active" AND fee_structures.deleted_at IS NULL',
                    'discount'
                )
                ->selectSub(
                    'SELECT COALESCE(SUM(amount),0) FROM fee_adjustments WHERE fee_adjustments.student_id = students.id AND fee_adjustments.deleted_at IS NULL',
                    'adjustments'
                )
                ->selectSub(
                    'SELECT COALESCE(SUM(amount_paid),0) FROM fee_payments WHERE fee_payments.student_id = students.id AND fee_payments.status = "posted" AND fee_payments.deleted_at IS NULL',
                    'paid'
                )
                ->selectSub(
                    'SELECT MAX(payment_date) FROM fee_payments WHERE fee_payments.student_id = students.id AND fee_payments.status = "posted" AND fee_payments.deleted_at IS NULL',
                    'last_payment_date'
                )
                ->from('students')
                ->whereNull('students.deleted_at');
        }, 't')->get();
    }
}
