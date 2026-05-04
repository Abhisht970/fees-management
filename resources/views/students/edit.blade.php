<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Student – {{ $student->name }}</h2></x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('students.update', $student) }}" class="bg-white rounded-lg shadow p-6 space-y-4">
                @csrf
                @method('PUT')
                @include('students._form', ['student' => $student])
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('students.show', $student) }}" class="px-3 py-1.5 text-sm border rounded hover:bg-gray-50">Cancel</a>
                    <button class="px-3 py-1.5 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
