<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $teachers = Teacher::query()
            ->with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%")
                        ->orWhere('specialization', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('teachers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTeacher($request);

        $createAccount = $request->boolean('create_account');

        if ($createAccount) {
            $request->validate([
                'email' => ['required', 'email', 'unique:users,email'],
                'account_password' => ['required', 'string', 'min:6'],
            ]);

            $user = User::create([
                'name' => $data['first_name'].' '.$data['last_name'],
                'email' => $request->string('email'),
                'password' => Hash::make($request->string('account_password')),
                'role' => 'teacher',
                'phone' => $data['phone'] ?? null,
                'status' => 'active',
            ]);

            $data['user_id'] = $user->id;
        }

        Teacher::create($data);

        return redirect()->route('teachers.index')->with('success', 'Teacher added successfully.');
    }

    public function show(Teacher $teacher): View
    {
        $teacher->load(['user', 'classSubjects.schoolClass', 'classSubjects.subject', 'attendances']);

        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teacher->load('classSubjects');

        return view('teachers.edit', compact('teacher', 'classes', 'subjects'));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $data = $this->validateTeacher($request, $teacher);

        $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateTeacher(Request $request, ?Teacher $teacher = null): array
    {
        return $request->validate([
            'employee_number' => ['required', 'string', 'max:50', Rule::unique('teachers', 'employee_number')->ignore($teacher)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'date_joined' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
