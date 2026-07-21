<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@school.com')->first();
    }

    public function test_login_with_email_redirects_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'login' => 'admin@school.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_with_username_works(): void
    {
        $response = $this->post('/login', [
            'login' => 'teacher',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $response = $this->from('/login')->post('/login', [
            'login' => 'admin@school.com',
            'password' => 'wrong',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_dashboard_dispatches_each_role_to_its_dashboard(): void
    {
        $map = [
            'admin@school.com' => 'admin.dashboard',
            'teacher@school.com' => 'teacher.dashboard',
            'accountant@school.com' => 'accountant.dashboard',
            'student@school.com' => 'student.dashboard',
        ];

        foreach ($map as $email => $route) {
            $user = User::where('email', $email)->first();
            $this->actingAs($user)->get('/dashboard')->assertRedirect(route($route));
            $this->actingAs($user)->get(route($route))->assertOk();
        }
    }

    public function test_student_cannot_access_admin_routes(): void
    {
        $student = User::where('email', 'student@school.com')->first();

        $this->actingAs($student)->get(route('students.index'))->assertForbidden();
        $this->actingAs($student)->get(route('teachers.index'))->assertForbidden();
    }

    public function test_admin_can_register_a_student(): void
    {
        $class = SchoolClass::first();

        $response = $this->actingAs($this->admin())->post(route('students.store'), [
            'admission_number' => 'ADM-TEST-1',
            'first_name' => 'New',
            'last_name' => 'Learner',
            'gender' => 'female',
            'class_id' => $class->id,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', ['admission_number' => 'ADM-TEST-1']);
    }

    public function test_accountant_records_payment_and_receipt_is_generated(): void
    {
        $accountant = User::where('email', 'accountant@school.com')->first();
        $student = Student::first();

        $response = $this->actingAs($accountant)->post(route('fees.store'), [
            'student_id' => $student->id,
            'amount_paid' => 5000,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ]);

        $payment = $student->feePayments()->latest('id')->first();
        $response->assertRedirect(route('fees.receipt', $payment));
        $this->assertStringStartsWith('REC-', $payment->receipt_number);
        $this->actingAs($accountant)->get(route('fees.receipt', $payment))->assertOk()->assertSee($payment->receipt_number);
    }

    public function test_teacher_enters_marks_and_grade_is_calculated(): void
    {
        $teacher = User::where('email', 'teacher@school.com')->first();
        $class = SchoolClass::where('name', 'Form 1')->first();
        $subject = Subject::first();
        $exam = Exam::first();
        $student = Student::where('class_id', $class->id)->first();

        $this->actingAs($teacher)->post(route('results.store'), [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'exam_id' => $exam->id,
            'marks' => [
                ['student_id' => $student->id, 'marks_obtained' => 85, 'total_marks' => 100],
            ],
        ])->assertRedirect();

        $mark = Mark::where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->where('exam_id', $exam->id)
            ->first();

        $this->assertEquals('A', $mark->grade);
        $this->assertEquals('Excellent', $mark->remark);
    }

    public function test_duplicate_marks_are_updated_not_duplicated(): void
    {
        $teacher = User::where('email', 'teacher@school.com')->first();
        $class = SchoolClass::where('name', 'Form 1')->first();
        $subject = Subject::first();
        $exam = Exam::first();
        $student = Student::where('class_id', $class->id)->first();

        $payload = fn ($score) => [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'exam_id' => $exam->id,
            'marks' => [['student_id' => $student->id, 'marks_obtained' => $score, 'total_marks' => 100]],
        ];

        $this->actingAs($teacher)->post(route('results.store'), $payload(40));
        $this->actingAs($teacher)->post(route('results.store'), $payload(45));

        $count = Mark::where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->where('exam_id', $exam->id)
            ->count();

        $this->assertEquals(1, $count);
        $this->assertEquals('F', Mark::gradeForPercentage(45));
    }

    public function test_attendance_is_recorded_and_not_duplicated(): void
    {
        $teacher = User::where('email', 'teacher@school.com')->first();
        $class = SchoolClass::where('name', 'Form 1')->first();
        $student = Student::where('class_id', $class->id)->first();

        $payload = fn ($status) => [
            'attendance_date' => now()->toDateString(),
            'class_id' => $class->id,
            'records' => [['student_id' => $student->id, 'status' => $status]],
        ];

        $this->actingAs($teacher)->post(route('attendance.store'), $payload('present'));
        $this->actingAs($teacher)->post(route('attendance.store'), $payload('absent'));

        $records = $student->attendances()->whereDate('attendance_date', now()->toDateString())->get();
        $this->assertCount(1, $records);
        $this->assertEquals('absent', $records->first()->status);
    }

    public function test_report_card_renders_with_average_and_decision(): void
    {
        $student = Student::where('admission_number', 'ADM-0001')->first();
        $exam = Exam::first();

        $this->actingAs($this->admin())
            ->get(route('report-cards.show', ['student' => $student, 'exam_id' => $exam->id]))
            ->assertOk()
            ->assertSee($student->admission_number);
    }

    public function test_all_admin_pages_render(): void
    {
        $student = Student::first();
        $class = SchoolClass::first();
        $subject = Subject::first();
        $exam = Exam::first();

        $paths = [
            route('admin.dashboard'),
            route('students.index'), route('students.create'), route('students.show', $student), route('students.edit', $student),
            route('teachers.index'), route('teachers.create'),
            route('accountants.index'), route('accountants.create'),
            route('classes.index'), route('classes.create'), route('classes.show', $class),
            route('subjects.index'), route('subjects.create'),
            route('exams.index'), route('exams.create'),
            route('results.index'), route('results.create', ['class_id' => $class->id, 'subject_id' => $subject->id, 'exam_id' => $exam->id]),
            route('results.summary', ['class_id' => $class->id, 'exam_id' => $exam->id]),
            route('report-cards.index'),
            route('attendance.index'), route('attendance.create', ['attendance_type' => 'student', 'class_id' => $class->id]),
            route('fee-categories.index'), route('fee-categories.create'),
            route('fees.index'), route('fees.create'), route('fees.report'),
        ];

        foreach ($paths as $path) {
            $this->actingAs($this->admin())->get($path)->assertOk();
        }
    }

    public function test_student_portal_pages_render(): void
    {
        $student = User::where('email', 'student@school.com')->first();

        foreach (['student.dashboard', 'portal.profile', 'portal.attendance', 'portal.fees', 'portal.results'] as $name) {
            $this->actingAs($student)->get(route($name))->assertOk();
        }
    }

    public function test_fee_balance_calculation(): void
    {
        $student = Student::where('admission_number', 'ADM-0001')->first();

        // Tuition 75000 + Registration 15000 = 90000 required, 40000 paid in seeder
        $this->assertEquals(90000, $student->totalFeesRequired());
        $this->assertEquals(40000, $student->totalFeesPaid());
        $this->assertEquals(50000, $student->feeBalance());
    }
}
