<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Services\FeeCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query()->orderBy('name');

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('admission_no', 'like', "%$search%")
                    ->orWhere('mobile_number', 'like', "%$search%");
            });
        }

        if ($class = $request->string('class')->trim()->toString()) {
            $query->where('class_name', $class);
        }

        $students = $query->paginate(20)->withQueryString();

        $classes = Student::query()
            ->select('class_name')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        return view('students.index', compact('students', 'classes'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Student created successfully.');
    }

    public function show(Student $student, FeeCalculationService $service): View
    {
        $student->load([
            'feeStructures' => fn ($q) => $q->orderByDesc('id'),
            'feePayments' => fn ($q) => $q->orderByDesc('payment_date')->orderByDesc('id'),
            'feeAdjustments' => fn ($q) => $q->orderByDesc('id'),
        ]);

        $summary = $service->summary($student);

        return view('students.show', compact('student', 'summary'));
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        abort_unless(auth()->user()?->can('manage students'), 403);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('status', 'Student archived (soft deleted). Payment history preserved.');
    }
}
