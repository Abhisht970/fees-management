<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">{{ $student->name }} <span class="text-gray-400 text-sm">({{ $student->admission_no }})</span></h2>
            <div class="flex gap-2">
                <a href="{{ route('payments.create', ['student_id' => $student->id]) }}" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700">+ Add Payment</a>
                <a href="{{ route('fee_structures.create', $student) }}" class="text-sm bg-gray-800 text-white px-3 py-1.5 rounded hover:bg-gray-700">+ Fee Structure</a>
                <a href="{{ route('students.edit', $student) }}" class="text-sm border px-3 py-1.5 rounded hover:bg-gray-50">Edit</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-emerald-50 p-3 text-sm text-emerald-700 border border-emerald-200">{{ session('status') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">Total Fees</div>
                    <div class="text-2xl font-semibold mt-1"><x-money :amount="$summary['total_fees']" /></div>
                    @if ($summary['discount'] > 0)
                        <div class="text-xs text-gray-500 mt-1">Discount <x-money :amount="$summary['discount']" /></div>
                    @endif
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">Total Paid</div>
                    <div class="text-2xl font-semibold text-emerald-600 mt-1"><x-money :amount="$summary['paid']" /></div>
                    @if ($summary['last_payment_date'])
                        <div class="text-xs text-gray-500 mt-1">Last paid {{ \Illuminate\Support\Carbon::parse($summary['last_payment_date'])->format('d M Y') }}</div>
                    @endif
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">Pending</div>
                    <div class="text-2xl font-semibold mt-1 {{ $summary['pending'] > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        <x-money :amount="$summary['pending']" />
                    </div>
                    <div class="text-xs uppercase tracking-wide text-gray-500 mt-1">Status: <span class="font-semibold">{{ $summary['status'] }}</span></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-4 py-3 border-b font-semibold">Profile</div>
                    <dl class="px-4 py-3 text-sm grid grid-cols-2 gap-y-2">
                        <dt class="text-gray-500">Class</dt><dd>{{ $student->class_name }}{{ $student->section ? ' / '.$student->section : '' }}</dd>
                        <dt class="text-gray-500">Father</dt><dd>{{ $student->father_name ?: '—' }}</dd>
                        <dt class="text-gray-500">Mobile</dt><dd>{{ $student->mobile_number ?: '—' }}</dd>
                        <dt class="text-gray-500">Year</dt><dd>{{ $student->academic_year }}</dd>
                        <dt class="text-gray-500">Status</dt><dd class="capitalize">{{ $student->status }}</dd>
                    </dl>
                </div>

                <div class="bg-white rounded-lg shadow">
                    <div class="px-4 py-3 border-b font-semibold">Fee Structures</div>
                    @if ($student->feeStructures->isEmpty())
                        <div class="p-4 text-sm text-gray-500">No fee structure assigned. <a class="text-indigo-600" href="{{ route('fee_structures.create', $student) }}">Assign one</a>.</div>
                    @else
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="text-left px-3 py-1.5">Year</th>
                                    <th class="text-left px-3 py-1.5">Type</th>
                                    <th class="text-right px-3 py-1.5">Total</th>
                                    <th class="text-right px-3 py-1.5">Discount</th>
                                    <th class="text-left px-3 py-1.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach ($student->feeStructures as $fs)
                                    <tr>
                                        <td class="px-3 py-1.5">{{ $fs->academic_year }}</td>
                                        <td class="px-3 py-1.5 capitalize">{{ str_replace('_', ' ', $fs->fees_type) }}</td>
                                        <td class="px-3 py-1.5 text-right"><x-money :amount="$fs->total_fees" /></td>
                                        <td class="px-3 py-1.5 text-right"><x-money :amount="$fs->discount_amount" /></td>
                                        <td class="px-3 py-1.5"><span class="text-xs px-2 py-0.5 rounded {{ $fs->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">{{ $fs->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="flex items-center justify-between px-4 py-3 border-b">
                    <h3 class="font-semibold">Payment History</h3>
                    <span class="text-xs text-gray-500">{{ $student->feePayments->count() }} entries</span>
                </div>
                @if ($student->feePayments->isEmpty())
                    <div class="p-4 text-sm text-gray-500">No payments yet. <a class="text-indigo-600" href="{{ route('payments.create', ['student_id' => $student->id]) }}">Record one</a>.</div>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="text-left px-3 py-1.5">Receipt</th>
                                <th class="text-left px-3 py-1.5">Date</th>
                                <th class="text-right px-3 py-1.5">Amount</th>
                                <th class="text-left px-3 py-1.5">Mode</th>
                                <th class="text-left px-3 py-1.5">Reference</th>
                                <th class="text-left px-3 py-1.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($student->feePayments as $p)
                                <tr class="hover:bg-gray-50 {{ $p->status === 'cancelled' ? 'opacity-60' : '' }}">
                                    <td class="px-3 py-1.5"><a class="text-indigo-600" href="{{ route('receipts.show', $p) }}">{{ $p->receipt_no }}</a></td>
                                    <td class="px-3 py-1.5">{{ $p->payment_date?->format('d M Y') }}</td>
                                    <td class="px-3 py-1.5 text-right"><x-money :amount="$p->amount_paid" /></td>
                                    <td class="px-3 py-1.5 capitalize">{{ $p->payment_mode }}</td>
                                    <td class="px-3 py-1.5">{{ $p->reference_no }}</td>
                                    <td class="px-3 py-1.5"><span class="text-xs px-2 py-0.5 rounded {{ $p->status === 'posted' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $p->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
