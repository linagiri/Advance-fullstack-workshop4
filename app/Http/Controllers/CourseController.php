<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    
    public function index(Request $request): View
    {
        $courses = $request->user()->isAdmin()
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('courses.index', ['courses' => $courses]);
    }

    
    public function search(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));

        $query = $request->user()->isAdmin()
            ? Course::with('user')
            : $request->user()->courses();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $courses = $query->latest()->get()->map(fn (Course $course) => [
            'id' => $course->id,
            'code' => $course->code,
            'name' => $course->name,
            'credits' => $course->credits,
            'owner' => $course->user?->name ?? 'No owner',
        ]);

        return response()->json($courses);
    }

    
    public function create(): View
    {
        return view('courses.create', ['course' => new Course()]);
    }

    
    public function store(Request $request): RedirectResponse
    {
        $course = $request->user()->courses()->create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    /**
     * Show one course.
     */
    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', ['course' => $course]);
    }

    /**
     * Show the form for editing a course.
     */
    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', ['course' => $course]);
    }

    /**
     * Save changes to a course.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules($course)));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Delete a course.
     */
    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    
    private function rules(?Course $course = null): array
    {
        return [
            'code' => [
                'required', 'string', 'max:20',
                Rule::unique('courses', 'code')->ignore($course?->id),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:60',
        ];
    }
}