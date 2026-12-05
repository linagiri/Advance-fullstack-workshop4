<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Students belong to the training institute, not to one staff member,
 * so every logged-in user has full access (no ownership gate here).
 */
class StudentController extends Controller
{
    /**
     * List all students.
     */
    public function index(): View
    {
        return view('students.index', [
            'students' => Student::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a student.
     * An empty Student is passed so the shared _form works for create and edit.
     */
    public function create(): View
    {
        return view('students.create', ['student' => new Student()]);
    }

    /**
     * Save a new student.
     */
    public function store(Request $request): RedirectResponse
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    /**
     * Show one student.
     */
    public function show(Student $student): View
    {
        return view('students.show', ['student' => $student]);
    }

    /**
     * Show the form for editing a student.
     */
    public function edit(Student $student): View
    {
        return view('students.edit', ['student' => $student]);
    }

    /**
     * Save changes to a student.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Delete a student.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    /**
     * Validation rules, written once and used by both store and update.
     * When updating, the student's own email is ignored by the unique check.
     */
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
