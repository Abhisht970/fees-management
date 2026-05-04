<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Fee Structure</h2></x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('fee_structures.update', $feeStructure) }}" class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year</label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', $feeStructure->academic_year) }}" class="w-full border-gray-300 rounded-md text-sm" required />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Fees</label>
                        <input type="number" step="0.01" min="0" name="total_fees" value="{{ old('total_fees', $feeStructure->total_fees) }}" class="w-full border-gray-300 rounded-md text-sm" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount</label>
                        <input type="number" step="0.01" min="0" name="discount_amount" value="{{ old('discount_amount', $feeStructure->discount_amount) }}" class="w-full border-gray-300 rounded-md text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full border-gray-300 rounded-md text-sm">
                            <option value="active" @selected($feeStructure->status === 'active')>Active</option>
                            <option value="inactive" @selected($feeStructure->status === 'inactive')>Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fees Type</label>
                        <select name="fees_type" class="w-full border-gray-300 rounded-md text-sm">
                            @foreach (['yearly','monthly','quarterly','one_time'] as $t)
                                <option value="{{ $t }}" @selected($feeStructure->fees_type === $t)>{{ ucfirst(str_replace('_',' ',$t)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('students.show', $feeStructure->student_id) }}" class="px-3 py-1.5 text-sm border rounded hover:bg-gray-50">Cancel</a>
                    <button class="px-3 py-1.5 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">Save</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
