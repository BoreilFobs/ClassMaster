<?php

namespace App\Http\Controllers;

use App\Models\FeeCategory;
use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeePaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = FeePayment::query()
            ->with(['student.schoolClass', 'feeCategory'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where('receipt_number', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('admission_number', 'like', "%{$search}%");
                    });
            })
            ->when($request->filled('class_id'), fn ($q) => $q->whereHas('student', fn ($s) => $s->where('class_id', $request->integer('class_id'))))
            ->when($request->filled('payment_method'), fn ($q) => $q->where('payment_method', $request->string('payment_method')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('payment_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('payment_date', '<=', $request->date('to')))
            ->latest('payment_date')
            ->paginate(15)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();
        $totalCollected = (float) FeePayment::sum('amount_paid');

        return view('fees.index', compact('payments', 'classes', 'totalCollected'));
    }

    public function create(Request $request): View
    {
        $students = Student::with('schoolClass')->orderBy('first_name')->get();
        $categories = FeeCategory::orderBy('name')->get();
        $selectedStudent = $request->filled('student_id') ? Student::find($request->integer('student_id')) : null;

        return view('fees.create', compact('students', 'categories', 'selectedStudent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'fee_category_id' => ['nullable', 'exists:fee_categories,id'],
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', Rule::in(['cash', 'mobile_money', 'bank_transfer', 'other'])],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'payment_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $data['receipt_number'] = FeePayment::generateReceiptNumber();
        $data['received_by'] = Auth::id();

        $payment = FeePayment::create($data);

        return redirect()->route('fees.receipt', $payment)->with('success', 'Payment recorded. Receipt '.$payment->receipt_number.' generated.');
    }

    public function show(FeePayment $fee): View
    {
        return $this->receipt($fee);
    }

    public function receipt(FeePayment $fee): View
    {
        $fee->load(['student.schoolClass', 'feeCategory', 'receiver']);

        return view('fees.receipt', ['payment' => $fee]);
    }

    public function destroy(FeePayment $fee): RedirectResponse
    {
        $fee->delete();

        return redirect()->route('fees.index')->with('success', 'Payment record deleted.');
    }

    /**
     * Financial report: balances per student and collection summary.
     */
    public function report(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        $students = Student::query()
            ->with('schoolClass')
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->integer('class_id')))
            ->orderBy('first_name')
            ->get()
            ->map(function (Student $student) {
                return [
                    'student' => $student,
                    'required' => $student->totalFeesRequired(),
                    'paid' => $student->totalFeesPaid(),
                    'balance' => $student->feeBalance(),
                ];
            });

        $summary = [
            'total_required' => $students->sum('required'),
            'total_paid' => $students->sum('paid'),
            'total_balance' => $students->sum(fn ($row) => max($row['balance'], 0)),
        ];

        return view('fees.report', compact('students', 'classes', 'summary'));
    }
}
