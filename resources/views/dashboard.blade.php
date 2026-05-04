<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fees Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-emerald-50 p-3 text-sm text-emerald-700 border border-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">Today's Collection</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-900">
                        <x-money :amount="$metrics['today_collection']" />
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">This Month</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-900">
                        <x-money :amount="$metrics['month_collection']" />
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">Total Pending</div>
                    <div class="mt-1 text-2xl font-semibold text-rose-600">
                        <x-money :amount="$metrics['total_pending']" />
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">Students With Dues</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $metrics['students_with_dues'] }}</div>
                    <div class="text-xs text-gray-500 mt-1">of {{ $metrics['students_count'] }} active</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase tracking-wide text-gray-500">Fully Paid</div>
                    <div class="mt-1 text-2xl font-semibold text-emerald-600">{{ $metrics['students_fully_paid'] }}</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="flex items-center justify-between px-4 py-3 border-b">
                    <h3 class="font-semibold text-gray-800">Recent Payments</h3>
                    <div class="flex gap-2">
                        <a href="{{ route('payments.create') }}" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700">+ Add Payment</a>
                        <a href="{{ route('pending.index') }}" class="text-sm bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1.5 rounded hover:bg-rose-100">View Pending</a>
                    </div>
                </div>
                @if ($recentPayments->isEmpty())
                    <div class="p-6 text-sm text-gray-500">No payments recorded yet. Click "Add Payment" to record the first one.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="text-left px-4 py-2 font-medium">Receipt</th>
                                    <th class="text-left px-4 py-2 font-medium">Date</th>
                                    <th class="text-left px-4 py-2 font-medium">Student</th>
                                    <th class="text-left px-4 py-2 font-medium">Class</th>
                                    <th class="text-right px-4 py-2 font-medium">Amount</th>
                                    <th class="text-left px-4 py-2 font-medium">Mode</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach ($recentPayments as $p)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2"><a class="text-indigo-600 hover:underline" href="{{ route('receipts.show', $p) }}">{{ $p->receipt_no }}</a></td>
                                        <td class="px-4 py-2">{{ $p->payment_date?->format('d M Y') }}</td>
                                        <td class="px-4 py-2">{{ $p->student?->name ?? '—' }}</td>
                                        <td class="px-4 py-2">{{ $p->student?->class_name }}{{ $p->student?->section ? ' / '.$p->student->section : '' }}</td>
                                        <td class="px-4 py-2 text-right"><x-money :amount="$p->amount_paid" /></td>
                                        <td class="px-4 py-2 capitalize">{{ $p->payment_mode }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
