<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Students') }}</h2>
            <a href="{{ route('students.create') }}" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700">+ New Student</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="rounded-md bg-emerald-50 p-3 text-sm text-emerald-700 border border-emerald-200">{{ session('status') }}</div>
            @endif

            <form method="GET" class="bg-white rounded-lg shadow p-4 grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name / admission / mobile"
                       class="border-gray-300 rounded-md text-sm md:col-span-2" />
                <select name="class" class="border-gray-300 rounded-md text-sm">
                    <option value="">All classes</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c }}" @selected(request('class') === $c)>Class {{ $c }}</option>
                    @endforeach
                </select>
                <button class="bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">Filter</button>
            </form>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left px-4 py-2 font-medium">Adm. No</th>
                            <th class="text-left px-4 py-2 font-medium">Name</th>
                            <th class="text-left px-4 py-2 font-medium">Class</th>
                            <th class="text-left px-4 py-2 font-medium">Father</th>
                            <th class="text-left px-4 py-2 font-medium">Mobile</th>
                            <th class="text-left px-4 py-2 font-medium">Year</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($students as $student)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $student->admission_no }}</td>
                                <td class="px-4 py-2"><a class="text-indigo-600 hover:underline" href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                                <td class="px-4 py-2">{{ $student->class_name }}{{ $student->section ? ' / '.$student->section : '' }}</td>
                                <td class="px-4 py-2">{{ $student->father_name }}</td>
                                <td class="px-4 py-2">{{ $student->mobile_number }}</td>
                                <td class="px-4 py-2">{{ $student->academic_year }}</td>
                                <td class="px-4 py-2 text-right">
                                    <a class="text-sm text-indigo-600 hover:underline" href="{{ route('students.show', $student) }}">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No students yet. <a href="{{ route('students.create') }}" class="text-indigo-600">Add the first one</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $students->links() }}</div>
        </div>
    </div>
</x-app-layout>
