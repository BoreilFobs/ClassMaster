<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $records = Attendance::query()
            ->with(['student', 'teacher', 'schoolClass'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('attendance_date', $request->date('date')))
            ->when($request->filled('attendance_type'), fn ($q) => $q->where('attendance_type', $request->string('attendance_type')))
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->integer('class_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('student_id'), fn ($q) => $q->where('student_id', $request->integer('student_id')))
            ->when($request->filled('teacher_id'), fn ($q) => $q->where('teacher_id', $request->integer('teacher_id')))
            ->latest('attendance_date')
            ->paginate(20)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();

        $summary = (clone $records)->getCollection();

        $statusSummary = Attendance::query()
            ->when($request->filled('date'), fn ($q) => $q->whereDate('attendance_date', $request->date('date')))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('attendance.index', compact('records', 'classes', 'statusSummary'));
    }

    public function create(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $teachers = Teacher::orderBy('first_name')->get();
        $type = $request->get('attendance_type', 'student');
        $date = $request->date('attendance_date') ?? today();

        $students = collect();
        $existing = collect();

        if ($type === 'student' && $request->filled('class_id')) {
            $students = Student::where('class_id', $request->integer('class_id'))
                ->where('status', 'active')
                ->orderBy('first_name')
                ->get();

            $existing = Attendance::where('attendance_type', 'student')
                ->whereDate('attendance_date', $date)
                ->where('class_id', $request->integer('class_id'))
                ->get()
                ->keyBy('student_id');
        }

        return view('attendance.create', [
            'classes' => $classes,
            'teachers' => $teachers,
            'students' => $students,
            'existing' => $existing,
            'type' => $type,
            'date' => $date instanceof Carbon ? $date->toDateString() : (string) $date,
            'selectedClassId' => $request->integer('class_id'),
        ]);
    }

    /**
     * Store student attendance for a whole class on a given date.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_date' => ['required', 'date'],
            'class_id' => ['required', 'exists:school_classes,id'],
            'records' => ['required', 'array'],
            'records.*.student_id' => ['required', 'exists:students,id'],
            'records.*.status' => ['required', Rule::in(['present', 'absent', 'late', 'excused'])],
            'records.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $saved = 0;

        foreach ($validated['records'] as $row) {
            $this->recordAttendance(
                ['attendance_type' => 'student', 'student_id' => $row['student_id']],
                $validated['attendance_date'],
                [
                    'class_id' => $validated['class_id'],
                    'status' => $row['status'],
                    'remarks' => $row['remarks'] ?? null,
                    'recorded_by' => Auth::id(),
                ],
            );

            $saved++;
        }

        return redirect()
            ->route('attendance.create', ['attendance_type' => 'student', 'class_id' => $validated['class_id'], 'attendance_date' => $validated['attendance_date']])
            ->with('success', "Attendance recorded for {$saved} student(s).");
    }

    /**
     * Store a single staff/teacher attendance entry.
     */
    public function storeStaff(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_date' => ['required', 'date'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'status' => ['required', Rule::in(['present', 'absent', 'late', 'excused'])],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $this->recordAttendance(
            ['attendance_type' => 'teacher', 'teacher_id' => $validated['teacher_id']],
            $validated['attendance_date'],
            [
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
                'recorded_by' => Auth::id(),
            ],
        );

        return redirect()->route('attendance.index')->with('success', 'Staff attendance recorded.');
    }

    /**
     * Update an existing attendance entry for the person on the given date, or create one.
     * Matching by date is done with whereDate so duplicate prevention is reliable across databases.
     *
     * @param  array<string, mixed>  $keys
     * @param  array<string, mixed>  $values
     */
    protected function recordAttendance(array $keys, string $date, array $values): void
    {
        $record = Attendance::query()
            ->where($keys)
            ->whereDate('attendance_date', $date)
            ->first() ?? new Attendance($keys + ['attendance_date' => $date]);

        $record->fill($values)->save();
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        $attendance->delete();

        return redirect()->route('attendance.index')->with('success', 'Attendance record deleted.');
    }
}
