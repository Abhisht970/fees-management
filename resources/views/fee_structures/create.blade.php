<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Assign Fee Structure – {{ $student->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('fee_structures.store') }}" class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf
                <input type="hidden" name="student_id" value="{{ $student->id }}" />

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year</label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', $student->academic_year) }}" class="w-full border-gray-300 rounded-md text-sm" required />
                    @error('academic_year')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Fees</label>
                        <input type="number" step="0.01" min="0" name="total_fees" value="{{ old('total_fees') }}" class="w-full border-gray-300 rounded-md text-sm" required />
                        @error('total_fees')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount</label>
                        <input type="number" step="0.01" min="0" name="discount_amount" value="{{ old('discount_amount', 0) }}" class="w-full border-gray-300 rounded-md text-sm" />
                        @error('discount_amount')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fees Type</label>
                        <select name="fees_type" class="w-full border-gray-300 rounded-md text-sm">
                            <option value="yearly">Yearly</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="one_time">One-time</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Frequency Count</label>
                        <input type="number" min="1" name="frequency_count" value="{{ old('frequency_count', 1) }}" class="w-full border-gray-300 rounded-md text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Late Fee Rule (optional, free text)</label>
                    <input type="text" name="late_fee_rule" class="w-full border-gray-300 rounded-md text-sm" />
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('students.show', $student) }}" class="px-3 py-1.5 text-sm border rounded hover:bg-gray-50">Cancel</a>
                    <button class="px-3 py-1.5 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">Assign</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
