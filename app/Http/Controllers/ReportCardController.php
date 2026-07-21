<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportCardController extends Controller
{
    /**
     * Select a student + exam to generate a report card.
     */
    public function index(Request $request): View
    {
        $students = Student::orderBy('first_name')->get();
        $exams = Exam::orderBy('name')->get();

        return view('results.report-card-select', compact('students', 'exams'));
    }

    /**
     * Display the report card for a student in a given exam.
     */
    public function show(Request $request, Student $student): View
    {
        $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
        ]);

        $exam = Exam::findOrFail($request->integer('exam_id'));

        $marks = Mark::with('subject')
            ->where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->get();

        $average = $marks->isNotEmpty() ? round($marks->avg(fn (Mark $m) => $m->percentage()), 2) : 0;
        $decision = $average >= 50 ? 'PASS' : 'FAIL';

        $student->load('schoolClass');

        return view('results.report-card', compact('student', 'exam', 'marks', 'average', 'decision'));
    }
}
