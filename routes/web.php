<?php

use App\Http\Controllers\AccountantController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\FeeCategoryController;
use App\Http\Controllers\FeePaymentController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role'])->group(function () {
    // Role-based dashboard dispatcher
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')->name('admin.dashboard');
    Route::get('/teacher/dashboard', [DashboardController::class, 'teacher'])
        ->middleware('role:teacher')->name('teacher.dashboard');
    Route::get('/accountant/dashboard', [DashboardController::class, 'accountant'])
        ->middleware('role:accountant')->name('accountant.dashboard');
    Route::get('/student/dashboard', [DashboardController::class, 'student'])
        ->middleware('role:student')->name('student.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Admin management
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('teachers', TeacherController::class);
        Route::resource('accountants', AccountantController::class);

        Route::resource('classes', ClassController::class)->parameters(['classes' => 'class']);
        Route::post('classes/{class}/subjects', [ClassController::class, 'assignSubject'])->name('classes.subjects.assign');
        Route::delete('classes/{class}/subjects/{subject}', [ClassController::class, 'removeSubject'])->name('classes.subjects.remove');

        Route::resource('subjects', SubjectController::class)->except('show');
        Route::resource('exams', ExamController::class)->except('show');
        Route::resource('fee-categories', FeeCategoryController::class)
            ->except('show')->parameters(['fee-categories' => 'feeCategory']);
    });

    /*
    |--------------------------------------------------------------------------
    | Fees & payments (admin + accountant)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,accountant')->group(function () {
        Route::get('fees', [FeePaymentController::class, 'index'])->name('fees.index');
        Route::get('fees/create', [FeePaymentController::class, 'create'])->name('fees.create');
        Route::post('fees', [FeePaymentController::class, 'store'])->name('fees.store');
        Route::get('fees/report', [FeePaymentController::class, 'report'])->name('fees.report');
        Route::get('fees/{fee}/receipt', [FeePaymentController::class, 'receipt'])->name('fees.receipt');
        Route::delete('fees/{fee}', [FeePaymentController::class, 'destroy'])->name('fees.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Results & attendance (admin + teacher)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('results', [ResultController::class, 'index'])->name('results.index');
        Route::get('results/create', [ResultController::class, 'create'])->name('results.create');
        Route::post('results', [ResultController::class, 'store'])->name('results.store');
        Route::get('results/summary', [ResultController::class, 'classSummary'])->name('results.summary');
        Route::delete('results/{result}', [ResultController::class, 'destroy'])->name('results.destroy');

        Route::get('report-cards', [ReportCardController::class, 'index'])->name('report-cards.index');
        Route::get('report-cards/{student}', [ReportCardController::class, 'show'])->name('report-cards.show');

        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::post('attendance/staff', [AttendanceController::class, 'storeStaff'])->name('attendance.staff');
        Route::delete('attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Student portal
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:student')->prefix('portal')->name('portal.')->group(function () {
        Route::get('profile', [StudentPortalController::class, 'profile'])->name('profile');
        Route::get('attendance', [StudentPortalController::class, 'attendance'])->name('attendance');
        Route::get('fees', [StudentPortalController::class, 'fees'])->name('fees');
        Route::get('results', [StudentPortalController::class, 'results'])->name('results');
    });
});
