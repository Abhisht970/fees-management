<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Add Payment</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('payments.store') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Student</label>
                    <select name="student_id" class="w-full border-gray-300 rounded-md text-sm" required>
                        <option value="">Select student…</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}" @selected(old('student_id', $student?->id) == $s->id)>
                                {{ $s->name }} ({{ $s->admission_no }} – Class {{ $s->class_name }}{{ $s->section ? '/'.$s->section : '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                        <input type="number" step="0.01" min="0.01" name="amount_paid" value="{{ old('amount_paid') }}" class="w-full border-gray-300 rounded-md text-sm" required />
                        @error('amount_paid')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Date</label>
                        <input type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" class="w-full border-gray-300 rounded-md text-sm" required />
                        @error('payment_date')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mode</label>
                        <select name="payment_mode" class="w-full border-gray-300 rounded-md text-sm" required>
                            @foreach (\App\Models\FeePayment::MODES as $m)
                                <option value="{{ $m }}" @selected(old('payment_mode', 'cash') === $m)>{{ ucfirst($m) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reference No (optional)</label>
                        <input type="text" name="reference_no" value="{{ old('reference_no') }}" class="w-full border-gray-300 rounded-md text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Note (optional)</label>
                    <textarea name="note" rows="2" class="w-full border-gray-300 rounded-md text-sm">{{ old('note') }}</textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 text-sm border rounded hover:bg-gray-50">Cancel</a>
                    <button class="px-3 py-1.5 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">Save & Generate Receipt</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
