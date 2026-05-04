<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelFeePaymentRequest;
use App\Http\Requests\StoreFeePaymentRequest;
use App\Models\FeePayment;
use App\Models\Student;
use App\Services\FeeCalculationService;
use App\Services\ReceiptNumberGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FeePaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = FeePayment::query()
            ->with(['student:id,name,class_name,section', 'collector:id,name'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id');

        if ($mode = $request->string('mode')->trim()->toString()) {
            $query->where('payment_mode', $mode);
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%$search%")
                    ->orWhere('reference_no', 'like', "%$search%")
                    ->orWhereHas('student', function ($q) use ($search) {
                        $q->where('name', 'like', "%$search%")
                            ->orWhere('admission_no', 'like', "%$search%")
                            ->orWhere('mobile_number', 'like', "%$search%");
                    });
            });
        }

        if ($from = $request->date('from')) {
            $query->whereDate('payment_date', '>=', $from);
        }

        if ($to = $request->date('to')) {
            $query->whereDate('payment_date', '<=', $to);
        }

        $payments = $query->paginate(25)->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request): View
    {
        abort_unless(auth()->user()?->can('record payments'), 403);

        $student = null;
        if ($id = $request->integer('student_id')) {
            $student = Student::find($id);
        }

        $students = Student::query()
            ->orderBy('name')
            ->limit(500)
            ->get(['id', 'name', 'admission_no', 'class_name', 'section']);

        return view('payments.create', compact('student', 'students'));
    }

    public function store(
        StoreFeePaymentRequest $request,
        ReceiptNumberGenerator $receipts,
        FeeCalculationService $service
    ): RedirectResponse {
        $data = $request->validated();
        $student = Student::findOrFail($data['student_id']);

        $error = $service->validatePaymentAmount($student, (float) $data['amount_paid']);
        if ($error) {
            return back()->withErrors(['amount_paid' => $error])->withInput();
        }

        $payment = DB::transaction(function () use ($data, $receipts, $student) {
            $structure = $student->activeFeeStructure();

            return FeePayment::create([
                'student_id' => $student->id,
                'fee_structure_id' => $data['fee_structure_id'] ?? $structure?->id,
                'receipt_no' => $receipts->next(),
                'amount_paid' => $data['amount_paid'],
                'payment_date' => $data['payment_date'],
                'payment_mode' => $data['payment_mode'],
                'reference_no' => $data['reference_no'] ?? null,
                'note' => $data['note'] ?? null,
                'collected_by' => auth()->id(),
                'status' => 'posted',
            ]);
        });

        return redirect()
            ->route('receipts.show', $payment)
            ->with('status', "Payment recorded. Receipt {$payment->receipt_no}.");
    }

    public function show(FeePayment $payment): RedirectResponse
    {
        return redirect()->route('receipts.show', $payment);
    }

    public function destroy(CancelFeePaymentRequest $request, FeePayment $payment): RedirectResponse
    {
        if ($payment->status === 'cancelled') {
            return back()->with('status', 'Payment is already cancelled.');
        }

        $payment->update([
            'status' => 'cancelled',
            'cancel_reason' => $request->validated('cancel_reason'),
            'cancelled_at' => now(),
            'cancelled_by' => auth()->id(),
        ]);

        return redirect()
            ->route('students.show', $payment->student_id)
            ->with('status', "Payment {$payment->receipt_no} marked cancelled.");
    }
}
