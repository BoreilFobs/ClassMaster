<?php

namespace Database\Seeders;

use App\Models\Accountant;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\FeeCategory;
use App\Models\FeePayment;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $year = (string) date('Y');

        /*
        |----------------------------------------------------------------------
        | Default accounts
        |----------------------------------------------------------------------
        */
        $admin = User::updateOrCreate(['email' => 'admin@school.com'], [
            'name' => 'System Administrator',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '670000000',
            'status' => 'active',
        ]);

        $teacherUser = User::updateOrCreate(['email' => 'teacher@school.com'], [
            'name' => 'John Teacher',
            'username' => 'teacher',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'status' => 'active',
        ]);

        $accountantUser = User::updateOrCreate(['email' => 'accountant@school.com'], [
            'name' => 'Mary Accountant',
            'username' => 'accountant',
            'password' => Hash::make('password'),
            'role' => 'accountant',
            'status' => 'active',
        ]);

        $studentUser = User::updateOrCreate(['email' => 'student@school.com'], [
            'name' => 'Sam Student',
            'username' => 'student',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'active',
        ]);

        /*
        |----------------------------------------------------------------------
        | Subjects
        |----------------------------------------------------------------------
        */
        $subjectData = [
            ['name' => 'Mathematics', 'code' => 'MATH', 'coefficient' => 4],
            ['name' => 'English Language', 'code' => 'ENG', 'coefficient' => 3],
            ['name' => 'Physics', 'code' => 'PHY', 'coefficient' => 3],
            ['name' => 'Biology', 'code' => 'BIO', 'coefficient' => 2],
            ['name' => 'History', 'code' => 'HIST', 'coefficient' => 2],
        ];
        $subjects = collect($subjectData)->map(
            fn ($s) => Subject::updateOrCreate(['code' => $s['code']], $s)
        );

        /*
        |----------------------------------------------------------------------
        | Teachers
        |----------------------------------------------------------------------
        */
        $teacher = Teacher::updateOrCreate(['employee_number' => 'EMP-001'], [
            'user_id' => $teacherUser->id,
            'first_name' => 'John',
            'last_name' => 'Teacher',
            'gender' => 'male',
            'phone' => '671111111',
            'qualification' => 'B.Sc Mathematics',
            'specialization' => 'Mathematics',
            'date_joined' => now()->subYears(3),
            'status' => 'active',
        ]);

        $teacher2 = Teacher::updateOrCreate(['employee_number' => 'EMP-002'], [
            'first_name' => 'Grace',
            'last_name' => 'Williams',
            'gender' => 'female',
            'phone' => '672222222',
            'qualification' => 'B.A English',
            'specialization' => 'English Language',
            'date_joined' => now()->subYears(2),
            'status' => 'active',
        ]);

        /*
        |----------------------------------------------------------------------
        | Accountant
        |----------------------------------------------------------------------
        */
        Accountant::updateOrCreate(['employee_number' => 'ACC-001'], [
            'user_id' => $accountantUser->id,
            'first_name' => 'Mary',
            'last_name' => 'Accountant',
            'gender' => 'female',
            'phone' => '673333333',
            'date_joined' => now()->subYear(),
            'status' => 'active',
        ]);

        /*
        |----------------------------------------------------------------------
        | Classes + subject assignments
        |----------------------------------------------------------------------
        */
        $form1 = SchoolClass::updateOrCreate(
            ['name' => 'Form 1', 'academic_year' => $year],
            ['level' => 'Lower Secondary', 'class_teacher_id' => $teacher->id, 'description' => 'First year class']
        );

        $form2 = SchoolClass::updateOrCreate(
            ['name' => 'Form 2', 'academic_year' => $year],
            ['level' => 'Lower Secondary', 'class_teacher_id' => $teacher2->id, 'description' => 'Second year class']
        );

        foreach ([$form1, $form2] as $class) {
            foreach ($subjects as $index => $subject) {
                $class->classSubjects()->updateOrCreate(
                    ['subject_id' => $subject->id],
                    ['teacher_id' => $index === 0 ? $teacher->id : $teacher2->id]
                );
            }
        }

        /*
        |----------------------------------------------------------------------
        | Fee categories
        |----------------------------------------------------------------------
        */
        FeeCategory::updateOrCreate(
            ['name' => 'Tuition Fee', 'academic_year' => $year],
            ['amount' => 75000, 'class_id' => null, 'description' => 'Annual tuition']
        );
        FeeCategory::updateOrCreate(
            ['name' => 'Registration Fee', 'academic_year' => $year],
            ['amount' => 15000, 'class_id' => null, 'description' => 'One-time registration']
        );

        /*
        |----------------------------------------------------------------------
        | Students
        |----------------------------------------------------------------------
        */
        $primaryStudent = Student::updateOrCreate(['admission_number' => 'ADM-0001'], [
            'user_id' => $studentUser->id,
            'first_name' => 'Sam',
            'last_name' => 'Student',
            'gender' => 'male',
            'date_of_birth' => now()->subYears(14),
            'place_of_birth' => 'Douala',
            'class_id' => $form1->id,
            'parent_name' => 'Robert Student',
            'parent_phone' => '674444444',
            'address' => 'Bonaberi, Douala',
            'admission_date' => now()->subMonths(8),
            'status' => 'active',
        ]);

        $names = [
            ['Alice', 'Johnson', 'female'], ['Brian', 'Smith', 'male'],
            ['Cynthia', 'Brown', 'female'], ['David', 'Owen', 'male'],
            ['Esther', 'Cole', 'female'], ['Frank', 'Mbah', 'male'],
        ];

        $allStudents = collect([$primaryStudent]);
        foreach ($names as $i => [$first, $last, $gender]) {
            $allStudents->push(Student::updateOrCreate(
                ['admission_number' => 'ADM-'.str_pad((string) ($i + 2), 4, '0', STR_PAD_LEFT)],
                [
                    'first_name' => $first,
                    'last_name' => $last,
                    'gender' => $gender,
                    'date_of_birth' => now()->subYears(14)->subMonths($i),
                    'class_id' => $i % 2 === 0 ? $form1->id : $form2->id,
                    'parent_name' => $last.' Parent',
                    'parent_phone' => '67500000'.$i,
                    'admission_date' => now()->subMonths(7),
                    'status' => 'active',
                ]
            ));
        }

        /*
        |----------------------------------------------------------------------
        | Exam + marks
        |----------------------------------------------------------------------
        */
        $exam = Exam::updateOrCreate(
            ['name' => 'First Term Examination', 'academic_year' => $year],
            ['term' => 'Term 1', 'start_date' => now()->subMonth(), 'end_date' => now()->subWeeks(3), 'status' => 'active']
        );

        foreach ($allStudents as $student) {
            foreach ($subjects as $subject) {
                $obtained = random_int(35, 95);
                $percentage = $obtained; // total is 100
                Mark::updateOrCreate(
                    ['student_id' => $student->id, 'subject_id' => $subject->id, 'exam_id' => $exam->id],
                    [
                        'class_id' => $student->class_id,
                        'teacher_id' => $teacher->id,
                        'marks_obtained' => $obtained,
                        'total_marks' => 100,
                        'grade' => Mark::gradeForPercentage($percentage),
                        'remark' => Mark::remarkForPercentage($percentage),
                    ]
                );
            }
        }

        /*
        |----------------------------------------------------------------------
        | Sample payments
        |----------------------------------------------------------------------
        */
        $tuition = FeeCategory::where('name', 'Tuition Fee')->first();
        foreach ($allStudents->take(4) as $student) {
            if ($student->feePayments()->exists()) {
                continue;
            }
            FeePayment::create([
                'student_id' => $student->id,
                'fee_category_id' => $tuition?->id,
                'amount_paid' => 40000,
                'payment_method' => 'cash',
                'payment_date' => now()->subWeeks(2),
                'received_by' => $accountantUser->id,
                'receipt_number' => FeePayment::generateReceiptNumber(),
                'remarks' => 'Part payment',
            ]);
        }

        /*
        |----------------------------------------------------------------------
        | Sample attendance (today)
        |----------------------------------------------------------------------
        */
        $statuses = ['present', 'present', 'absent', 'late', 'present', 'excused', 'present'];
        foreach ($allStudents as $i => $student) {
            Attendance::updateOrCreate(
                ['attendance_type' => 'student', 'student_id' => $student->id, 'attendance_date' => today()],
                [
                    'class_id' => $student->class_id,
                    'status' => $statuses[$i % count($statuses)],
                    'recorded_by' => $teacherUser->id,
                ]
            );
        }
    }
}
