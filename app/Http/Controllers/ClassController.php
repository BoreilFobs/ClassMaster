<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(Request $request): View
    {
        $classes = SchoolClass::query()
            ->with('classTeacher')
            ->withCount('students')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('classes.index', compact('classes'));
    }

    public function create(): View
    {
        $teachers = Teacher::orderBy('first_name')->get();

        return view('classes.create', compact('teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        SchoolClass::create($this->validateClass($request));

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $class): View
    {
        $class->load(['classTeacher', 'students', 'classSubjects.subject', 'classSubjects.teacher']);
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::orderBy('first_name')->get();
        $assignedSubjectIds = $class->classSubjects->pluck('subject_id')->all();

        return view('classes.show', compact('class', 'subjects', 'teachers', 'assignedSubjectIds'));
    }

    public function edit(SchoolClass $class): View
    {
        $teachers = Teacher::orderBy('first_name')->get();

        return view('classes.edit', compact('class', 'teachers'));
    }

    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        $class->update($this->validateClass($request));

        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }

    /**
     * Assign a subject (and optional teacher) to the class.
     */
    public function assignSubject(Request $request, SchoolClass $class): RedirectResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        $class->classSubjects()->updateOrCreate(
            ['subject_id' => $data['subject_id']],
            ['teacher_id' => $data['teacher_id'] ?? null],
        );

        return redirect()->route('classes.show', $class)->with('success', 'Subject assigned to class.');
    }

    public function removeSubject(SchoolClass $class, Subject $subject): RedirectResponse
    {
        $class->classSubjects()->where('subject_id', $subject->id)->delete();

        return redirect()->route('classes.show', $class)->with('success', 'Subject removed from class.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateClass(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'level' => ['nullable', 'string', 'max:100'],
            'academic_year' => ['required', 'string', 'max:20'],
            'class_teacher_id' => ['nullable', 'exists:teachers,id'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
