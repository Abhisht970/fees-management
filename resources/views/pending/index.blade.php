<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Pending Fees</h2></x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <form method="GET" class="bg-white rounded-lg shadow p-4 grid grid-cols-1 md:grid-cols-5 gap-3">
                <input name="q" value="{{ $search }}" placeholder="Search name / admission" class="border-gray-300 rounded-md text-sm md:col-span-2" />
                <select name="class" class="border-gray-300 rounded-md text-sm">
                    <option value="">All classes</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c }}" @selected($class === $c)>Class {{ $c }}</option>
                    @endforeach
                </select>
                <select name="filter" class="border-gray-300 rounded-md text-sm">
                    <option value="">Any status</option>
                    <option value="pending" @selected($filter === 'pending')>Has dues</option>
                    <option value="partial" @selected($filter === 'partial')>Partial</option>
                    <option value="unpaid" @selected($filter === 'unpaid')>Not paid</option>
                    <option value="paid" @selected($filter === 'paid')>Fully paid</option>
                </select>
                <button class="bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">Filter</button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase text-gray-500">Students Listed</div>
                    <div class="text-2xl font-semibold mt-1">{{ $totals['count'] }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase text-gray-500">Total Pending (filtered)</div>
                    <div class="text-2xl font-semibold mt-1 text-rose-600"><x-money :amount="$totals['pending']" /></div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-xs uppercase text-gray-500">Total Paid (filtered)</div>
                    <div class="text-2xl font-semibold mt-1 text-emerald-600"><x-money :amount="$totals['paid']" /></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-4 py-2 font-medium">Student</th>
                            <th class="text-left px-4 py-2 font-medium">Class</th>
                            <th class="text-right px-4 py-2 font-medium">Total Fees</th>
                            <th class="text-right px-4 py-2 font-medium">Paid</th>
                            <th class="text-right px-4 py-2 font-medium">Pending</th>
                            <th class="text-left px-4 py-2 font-medium">Last Payment</th>
                            <th class="text-left px-4 py-2 font-medium">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($rows as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2"><a class="text-indigo-600" href="{{ route('students.show', $row->student_id) }}">{{ $row->name }}</a><div class="text-xs text-gray-500">{{ $row->admission_no }}</div></td>
                                <td class="px-4 py-2">{{ $row->class_name }}{{ $row->section ? ' / '.$row->section : '' }}</td>
                                <td class="px-4 py-2 text-right"><x-money :amount="$row->total_fees" /></td>
                                <td class="px-4 py-2 text-right text-emerald-700"><x-money :amount="$row->paid" /></td>
                                <td class="px-4 py-2 text-right {{ $row->pending > 0 ? 'text-rose-600 font-semibold' : 'text-gray-500' }}"><x-money :amount="$row->pending" /></td>
                                <td class="px-4 py-2">{{ $row->last_payment_date ? \Illuminate\Support\Carbon::parse($row->last_payment_date)->format('d M Y') : '—' }}</td>
                                <td class="px-4 py-2">
                                    @php
                                        $colors = [
                                            'paid' => 'bg-emerald-100 text-emerald-700',
                                            'partial' => 'bg-amber-100 text-amber-700',
                                            'unpaid' => 'bg-rose-100 text-rose-700',
                                            'overpaid' => 'bg-indigo-100 text-indigo-700',
                                        ];
                                    @endphp
                                    <span class="text-xs px-2 py-0.5 rounded {{ $colors[$row->row_status] ?? 'bg-gray-100 text-gray-700' }}">{{ $row->row_status }}</span>
                                </td>
                                <td class="px-4 py-2 text-right">
                                    <a href="{{ route('payments.create', ['student_id' => $row->student_id]) }}" class="text-indigo-600 text-sm">Collect</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No matching students.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
