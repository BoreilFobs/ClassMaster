<?php

namespace App\Http\Controllers;

use App\Models\Accountant;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\FeePayment;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Redirect the authenticated user to their role-specific dashboard.
     */
    public function index(): RedirectResponse
    {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'accountant' => redirect()->route('accountant.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }

    public function admin(): View
    {
        $stats = [
            'students' => Student::count(),
            'teachers' => Teacher::count(),
            'accountants' => Accountant::count(),
            'classes' => SchoolClass::count(),
            'subjects' => Subject::count(),
            'exams' => Exam::count(),
            'total_payments' => (float) FeePayment::sum('amount_paid'),
        ];

        $pendingBalance = Student::all()->sum(fn (Student $student) => max($student->feeBalance(), 0));

        $attendanceSummary = Attendance::query()
            ->whereDate('attendance_date', today())
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentStudents = Student::with('schoolClass')->latest()->take(5)->get();
        $recentPayments = FeePayment::with('student')->latest()->take(5)->get();
        $recentExams = Exam::latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'stats',
            'pendingBalance',
            'attendanceSummary',
            'recentStudents',
            'recentPayments',
            'recentExams',
        ));
    }

    public function teacher(): View
    {
        $teacher = Auth::user()->teacher;

        $classSubjects = collect();
        $classIds = collect();

        if ($teacher) {
            $classSubjects = $teacher->classSubjects()->with(['schoolClass', 'subject'])->get();
            $classIds = $classSubjects->pluck('class_id')->unique();
        }

        $stats = [
            'classes' => $classIds->count(),
            'subjects' => $classSubjects->pluck('subject_id')->unique()->count(),
            'students' => Student::whereIn('class_id', $classIds)->count(),
            'marks_entered' => $teacher ? Mark::where('teacher_id', $teacher->id)->count() : 0,
        ];

        $recentExams = Exam::where('status', 'active')->latest()->take(5)->get();

        return view('dashboard.teacher', compact('teacher', 'classSubjects', 'stats', 'recentExams'));
    }

    public function accountant(): View
    {
        $stats = [
            'students' => Student::count(),
            'total_payments' => (float) FeePayment::sum('amount_paid'),
            'payments_today' => (float) FeePayment::whereDate('payment_date', today())->sum('amount_paid'),
            'payments_count' => FeePayment::count(),
        ];

        $pendingBalance = Student::all()->sum(fn (Student $student) => max($student->feeBalance(), 0));

        $recentPayments = FeePayment::with('student')->latest()->take(8)->get();

        return view('dashboard.accountant', compact('stats', 'pendingBalance', 'recentPayments'));
    }

    public function student(): View
    {
        $student = Auth::user()->student;

        $attendanceSummary = collect();
        $recentMarks = collect();
        $balance = 0;
        $totalPaid = 0;
        $totalRequired = 0;

        if ($student) {
            $attendanceSummary = $student->attendances()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $recentMarks = $student->marks()->with(['subject', 'exam'])->latest()->take(5)->get();
            $totalRequired = $student->totalFeesRequired();
            $totalPaid = $student->totalFeesPaid();
            $balance = $student->feeBalance();
        }

        return view('dashboard.student', compact(
            'student',
            'attendanceSummary',
            'recentMarks',
            'balance',
            'totalPaid',
            'totalRequired',
        ));
    }
}
