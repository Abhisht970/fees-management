<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Receipt {{ $payment->receipt_no }}</h2>
            <div class="flex gap-2">
                <button onclick="window.print()" class="text-sm bg-gray-800 text-white px-3 py-1.5 rounded hover:bg-gray-700 print:hidden">Print</button>
                <a href="{{ route('students.show', $payment->student_id) }}" class="text-sm border px-3 py-1.5 rounded hover:bg-gray-50 print:hidden">Back to Student</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8 print:shadow-none print:p-4">
                <div class="flex justify-between items-start border-b pb-4">
                    <div>
                        <div class="text-xs uppercase text-gray-500">{{ config('app.name') }}</div>
                        <div class="text-2xl font-bold text-gray-800">Fee Receipt</div>
                        <div class="text-xs text-gray-500 mt-1">School Logo / Header (placeholder)</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Receipt No.</div>
                        <div class="text-lg font-semibold">{{ $payment->receipt_no }}</div>
                        <div class="text-sm text-gray-500 mt-1">Date</div>
                        <div>{{ $payment->payment_date?->format('d M Y') }}</div>
                    </div>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-y-2 text-sm">
                    <dt class="text-gray-500">Student</dt><dd class="font-semibold">{{ $payment->student?->name }}</dd>
                    <dt class="text-gray-500">Admission No.</dt><dd>{{ $payment->student?->admission_no }}</dd>
                    <dt class="text-gray-500">Class</dt><dd>{{ $payment->student?->class_name }}{{ $payment->student?->section ? ' / '.$payment->student->section : '' }}</dd>
                    <dt class="text-gray-500">Father</dt><dd>{{ $payment->student?->father_name ?: '—' }}</dd>
                    <dt class="text-gray-500">Payment Mode</dt><dd class="capitalize">{{ $payment->payment_mode }}</dd>
                    @if ($payment->reference_no)
                        <dt class="text-gray-500">Reference</dt><dd>{{ $payment->reference_no }}</dd>
                    @endif
                    @if ($payment->note)
                        <dt class="text-gray-500">Note</dt><dd>{{ $payment->note }}</dd>
                    @endif
                    <dt class="text-gray-500">Collected By</dt><dd>{{ $payment->collector?->name ?? '—' }}</dd>
                </dl>

                <div class="mt-6 grid grid-cols-2 gap-4 border-t pt-4">
                    <div class="bg-emerald-50 rounded p-3">
                        <div class="text-xs uppercase text-gray-500">Amount Paid</div>
                        <div class="text-2xl font-bold text-emerald-700"><x-money :amount="$payment->amount_paid" /></div>
                    </div>
                    <div class="bg-rose-50 rounded p-3">
                        <div class="text-xs uppercase text-gray-500">Balance After Payment</div>
                        <div class="text-2xl font-bold {{ $summary['pending'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                            <x-money :amount="$summary['pending']" />
                        </div>
                    </div>
                </div>

                @if ($payment->status === 'cancelled')
                    <div class="mt-4 bg-rose-100 text-rose-700 rounded p-3 text-sm">
                        <div class="font-semibold">CANCELLED</div>
                        <div>{{ $payment->cancel_reason }}</div>
                    </div>
                @endif

                <div class="mt-6 text-xs text-gray-500 border-t pt-4">
                    Generated electronically on {{ $payment->created_at?->format('d M Y, H:i') }}.
                    This is a computer generated receipt.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
