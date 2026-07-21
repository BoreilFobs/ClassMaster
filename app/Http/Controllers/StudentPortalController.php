<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function profile(): View|RedirectResponse
    {
        $student = $this->student();

        if (! $student) {
            return $this->noProfile();
        }

        $student->load('schoolClass');

        return view('portal.profile', compact('student'));
    }

    public function attendance(): View|RedirectResponse
    {
        $student = $this->student();

        if (! $student) {
            return $this->noProfile();
        }

        $records = $student->attendances()->with('schoolClass')->latest('attendance_date')->paginate(20);
        $summary = $student->attendances()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('portal.attendance', compact('student', 'records', 'summary'));
    }

    public function fees(): View|RedirectResponse
    {
        $student = $this->student();

        if (! $student) {
            return $this->noProfile();
        }

        $payments = $student->feePayments()->with('feeCategory')->latest('payment_date')->get();
        $totalRequired = $student->totalFeesRequired();
        $totalPaid = $student->totalFeesPaid();
        $balance = $student->feeBalance();

        return view('portal.fees', compact('student', 'payments', 'totalRequired', 'totalPaid', 'balance'));
    }

    public function results(): View|RedirectResponse
    {
        $student = $this->student();

        if (! $student) {
            return $this->noProfile();
        }

        $marks = $student->marks()->with(['subject', 'exam'])->get()->groupBy('exam_id');
        $exams = $student->marks()->with('exam')->get()->pluck('exam')->unique('id');

        return view('portal.results', compact('student', 'marks', 'exams'));
    }

    protected function student()
    {
        return Auth::user()->student;
    }

    protected function noProfile(): RedirectResponse
    {
        return redirect()->route('student.dashboard')
            ->with('error', 'No student profile is linked to your account. Please contact the administrator.');
    }
}
