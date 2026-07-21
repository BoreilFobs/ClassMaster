<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function index(Request $request): View
    {
        $marks = Mark::query()
            ->with(['student', 'subject', 'exam', 'schoolClass'])
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->integer('class_id')))
            ->when($request->filled('exam_id'), fn ($q) => $q->where('exam_id', $request->integer('exam_id')))
            ->when($request->filled('subject_id'), fn ($q) => $q->where('subject_id', $request->integer('subject_id')))
            ->when($request->filled('student_id'), fn ($q) => $q->where('student_id', $request->integer('student_id')))
            ->when($this->teacherScopeId(), fn ($q, $teacherId) => $q->where('teacher_id', $teacherId))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();
        $exams = Exam::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('results.index', compact('marks', 'classes', 'exams', 'subjects'));
    }

    public function create(Request $request): View
    {
        $classes = $this->accessibleClasses();
        $exams = Exam::where('status', 'active')->orderBy('name')->get();
        $subjects = $this->accessibleSubjects();

        $students = collect();
        $existingMarks = collect();
        $selected = [
            'class_id' => $request->integer('class_id'),
            'subject_id' => $request->integer('subject_id'),
            'exam_id' => $request->integer('exam_id'),
        ];

        if ($selected['class_id'] && $selected['subject_id'] && $selected['exam_id']) {
            $students = Student::where('class_id', $selected['class_id'])
                ->where('status', 'active')
                ->orderBy('first_name')
                ->get();

            $existingMarks = Mark::where('class_id', $selected['class_id'])
                ->where('subject_id', $selected['subject_id'])
                ->where('exam_id', $selected['exam_id'])
                ->get()
                ->keyBy('student_id');
        }

        return view('results.create', compact('classes', 'exams', 'subjects', 'students', 'existingMarks', 'selected'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:school_classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'exam_id' => ['required', 'exists:exams,id'],
            'marks' => ['required', 'array'],
            'marks.*.student_id' => ['required', 'exists:students,id'],
            'marks.*.marks_obtained' => ['nullable', 'numeric', 'min:0'],
            'marks.*.total_marks' => ['required', 'numeric', 'min:1'],
        ]);

        $teacher = Auth::user()->teacher;
        $saved = 0;

        foreach ($validated['marks'] as $row) {
            if ($row['marks_obtained'] === null || $row['marks_obtained'] === '') {
                continue;
            }

            $obtained = (float) $row['marks_obtained'];
            $total = (float) $row['total_marks'];
            $percentage = $total > 0 ? ($obtained / $total) * 100 : 0;

            Mark::updateOrCreate(
                [
                    'student_id' => $row['student_id'],
                    'subject_id' => $validated['subject_id'],
                    'exam_id' => $validated['exam_id'],
                ],
                [
                    'class_id' => $validated['class_id'],
                    'teacher_id' => $teacher?->id,
                    'marks_obtained' => $obtained,
                    'total_marks' => $total,
                    'grade' => Mark::gradeForPercentage($percentage),
                    'remark' => Mark::remarkForPercentage($percentage),
                ],
            );

            $saved++;
        }

        return redirect()
            ->route('results.create', $request->only('class_id', 'subject_id', 'exam_id'))
            ->with('success', "{$saved} mark(s) saved successfully.");
    }

    public function destroy(Mark $result): RedirectResponse
    {
        $result->delete();

        return redirect()->back()->with('success', 'Mark deleted successfully.');
    }

    /**
     * Class performance summary for a chosen class + exam.
     */
    public function classSummary(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $exams = Exam::orderBy('name')->get();

        $rows = collect();
        $schoolClass = null;
        $exam = null;

        if ($request->filled('class_id') && $request->filled('exam_id')) {
            $schoolClass = SchoolClass::findOrFail($request->integer('class_id'));
            $exam = Exam::findOrFail($request->integer('exam_id'));

            $students = Student::where('class_id', $schoolClass->id)->orderBy('first_name')->get();

            $rows = $students->map(function (Student $student) use ($exam) {
                $marks = Mark::where('student_id', $student->id)->where('exam_id', $exam->id)->get();
                $average = $marks->isNotEmpty() ? round($marks->avg(fn (Mark $m) => $m->percentage()), 2) : 0;

                return [
                    'student' => $student,
                    'subjects_count' => $marks->count(),
                    'average' => $average,
                    'grade' => Mark::gradeForPercentage($average),
                    'status' => $average >= 50 ? 'Pass' : 'Fail',
                ];
            })->sortByDesc('average')->values();
        }

        return view('results.summary', compact('classes', 'exams', 'rows', 'schoolClass', 'exam'));
    }

    /**
     * Returns the teacher id to scope queries by, or null when the user is not a teacher.
     */
    protected function teacherScopeId(): ?int
    {
        $user = Auth::user();

        return $user->isTeacher() ? $user->teacher?->id : null;
    }

    protected function accessibleClasses()
    {
        $user = Auth::user();

        if ($user->isTeacher() && $user->teacher) {
            $ids = $user->teacher->classSubjects()->pluck('class_id')->unique();

            return SchoolClass::whereIn('id', $ids)->orderBy('name')->get();
        }

        return SchoolClass::orderBy('name')->get();
    }

    protected function accessibleSubjects()
    {
        $user = Auth::user();

        if ($user->isTeacher() && $user->teacher) {
            $ids = $user->teacher->classSubjects()->pluck('subject_id')->unique();

            return Subject::whereIn('id', $ids)->orderBy('name')->get();
        }

        return Subject::orderBy('name')->get();
    }
}
