<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Payment History</h2>
            <a href="{{ route('payments.create') }}" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700">+ Add Payment</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <form method="GET" class="bg-white rounded-lg shadow p-4 grid grid-cols-1 md:grid-cols-6 gap-3">
                <input name="q" value="{{ request('q') }}" placeholder="Receipt / Reference / Student"
                       class="border-gray-300 rounded-md text-sm md:col-span-2" />
                <select name="mode" class="border-gray-300 rounded-md text-sm">
                    <option value="">All modes</option>
                    @foreach (\App\Models\FeePayment::MODES as $m)
                        <option value="{{ $m }}" @selected(request('mode') === $m)>{{ ucfirst($m) }}</option>
                    @endforeach
                </select>
                <select name="status" class="border-gray-300 rounded-md text-sm">
                    <option value="">All statuses</option>
                    <option value="posted" @selected(request('status') === 'posted')>Posted</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded-md text-sm" />
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded-md text-sm" />
                <button class="bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700 md:col-span-1">Filter</button>
            </form>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-4 py-2 font-medium">Receipt</th>
                            <th class="text-left px-4 py-2 font-medium">Date</th>
                            <th class="text-left px-4 py-2 font-medium">Student</th>
                            <th class="text-left px-4 py-2 font-medium">Class</th>
                            <th class="text-right px-4 py-2 font-medium">Amount</th>
                            <th class="text-left px-4 py-2 font-medium">Mode</th>
                            <th class="text-left px-4 py-2 font-medium">Reference</th>
                            <th class="text-left px-4 py-2 font-medium">Status</th>
                            <th class="text-left px-4 py-2 font-medium">By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($payments as $p)
                            <tr class="hover:bg-gray-50 {{ $p->status === 'cancelled' ? 'opacity-60' : '' }}">
                                <td class="px-4 py-2"><a class="text-indigo-600" href="{{ route('receipts.show', $p) }}">{{ $p->receipt_no }}</a></td>
                                <td class="px-4 py-2">{{ $p->payment_date?->format('d M Y') }}</td>
                                <td class="px-4 py-2"><a class="text-indigo-600" href="{{ route('students.show', $p->student_id) }}">{{ $p->student?->name }}</a></td>
                                <td class="px-4 py-2">{{ $p->student?->class_name }}{{ $p->student?->section ? '/'.$p->student->section : '' }}</td>
                                <td class="px-4 py-2 text-right"><x-money :amount="$p->amount_paid" /></td>
                                <td class="px-4 py-2 capitalize">{{ $p->payment_mode }}</td>
                                <td class="px-4 py-2">{{ $p->reference_no }}</td>
                                <td class="px-4 py-2"><span class="text-xs px-2 py-0.5 rounded {{ $p->status === 'posted' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $p->status }}</span></td>
                                <td class="px-4 py-2">{{ $p->collector?->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">No payments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $payments->links() }}</div>
        </div>
    </div>
</x-app-layout>
