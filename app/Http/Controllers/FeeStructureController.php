<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFeeStructureRequest;
use App\Http\Requests\UpdateFeeStructureRequest;
use App\Models\FeeStructure;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FeeStructureController extends Controller
{
    public function index()
    {
        return redirect()->route('students.index');
    }

    public function create(Student $student): View
    {
        abort_unless(auth()->user()?->can('manage fee structures'), 403);

        return view('fee_structures.create', compact('student'));
    }

    public function store(StoreFeeStructureRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            // Only one active fee structure per student per academic year.
            FeeStructure::query()
                ->where('student_id', $data['student_id'])
                ->where('academic_year', $data['academic_year'])
                ->where('status', 'active')
                ->update(['status' => 'inactive']);

            FeeStructure::create($data + ['status' => $data['status'] ?? 'active']);
        });

        return redirect()
            ->route('students.show', $data['student_id'])
            ->with('status', 'Fee structure assigned.');
    }

    public function edit(FeeStructure $fee_structure): View
    {
        abort_unless(auth()->user()?->can('manage fee structures'), 403);

        return view('fee_structures.edit', ['feeStructure' => $fee_structure]);
    }

    public function update(UpdateFeeStructureRequest $request, FeeStructure $fee_structure): RedirectResponse
    {
        $fee_structure->update($request->validated());

        return redirect()
            ->route('students.show', $fee_structure->student_id)
            ->with('status', 'Fee structure updated.');
    }

    public function destroy(FeeStructure $fee_structure): RedirectResponse
    {
        abort_unless(auth()->user()?->can('manage fee structures'), 403);

        $studentId = $fee_structure->student_id;
        $fee_structure->delete();

        return redirect()
            ->route('students.show', $studentId)
            ->with('status', 'Fee structure archived.');
    }

    public function show(FeeStructure $fee_structure): RedirectResponse
    {
        return redirect()->route('students.show', $fee_structure->student_id);
    }
}
