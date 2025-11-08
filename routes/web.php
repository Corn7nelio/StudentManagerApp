<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\{
    StudentController, LevelController, EnrollmentController,
    PaymentController, NeedController, ReportController
};

Route::get('/', fn() => redirect()->route('students.index'));

Route::resource('students', StudentController::class)->only(['index','create','store','show']);
Route::resource('levels', LevelController::class)->only(['index','create','store']);

Route::get('enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
Route::get('enrollments/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
Route::get('enrollments/{enrollment}/receipt', [EnrollmentController::class, 'receipt'])->name('enrollments.receipt');

Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');

Route::get('needs', [NeedController::class, 'index'])->name('needs.index');
Route::get('needs/create', [NeedController::class, 'create'])->name('needs.create');
Route::post('needs', [NeedController::class, 'store'])->name('needs.store');

// Rapports
Route::get('reports/levels', [ReportController::class, 'levels'])->name('reports.levels');
Route::get('reports/balances', [ReportController::class, 'balances'])->name('reports.balances');
