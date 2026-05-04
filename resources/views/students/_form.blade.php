@props(['student' => null])
@php
    $student ??= new \App\Models\Student();
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Admission No.</label>
        <input type="text" name="admission_no" value="{{ old('admission_no', $student->admission_no) }}" class="w-full border-gray-300 rounded-md text-sm" required />
        @error('admission_no')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full border-gray-300 rounded-md text-sm" required />
        @error('name')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Father's Name</label>
        <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}" class="w-full border-gray-300 rounded-md text-sm" />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Mobile</label>
        <input type="text" name="mobile_number" value="{{ old('mobile_number', $student->mobile_number) }}" class="w-full border-gray-300 rounded-md text-sm" />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
        <input type="text" name="class_name" value="{{ old('class_name', $student->class_name) }}" class="w-full border-gray-300 rounded-md text-sm" required />
        @error('class_name')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Section</label>
        <input type="text" name="section" value="{{ old('section', $student->section) }}" class="w-full border-gray-300 rounded-md text-sm" />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year (e.g. 2025-26)</label>
        <input type="text" name="academic_year" value="{{ old('academic_year', $student->academic_year ?? now()->year.'-'.substr(now()->year + 1, -2)) }}" class="w-full border-gray-300 rounded-md text-sm" required />
        @error('academic_year')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
        <select name="status" class="w-full border-gray-300 rounded-md text-sm">
            <option value="active" @selected(old('status', $student->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $student->status ?? 'active') === 'inactive')>Inactive</option>
        </select>
    </div>
</div>
