<?php

use App\Http\Controllers\CalculateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\Auth\UserController as AuthUserController;
use App\Http\Controllers\PSUController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentMgmt\DegreesController;
use App\Http\Controllers\StudentMgmt\StudentsController;
use App\Http\Controllers\TeacherMgmt\TeachersController;
use App\Http\Middleware\MiddlewareOne;
use App\Http\Middleware\MiddlewareTwo;
use App\Http\Middleware\PromotionMW;
use Illuminate\Support\Facades\Route;

Route::view('/maintenance', 'maintenance')->name('maintenance');

Route::redirect('/maintainance', '/maintenance')->name('maintainance');

Route::get('/', [AuthUserController::class, 'login'])->name('login');
Route::get('/login', fn () => redirect()->route('login'))->name('login.page');
Route::post('/login', [AuthUserController::class, 'authenticate'])->name('login.authenticate');

Route::middleware(['session.auth'])->group(function () {
    Route::post('/logout', [AuthUserController::class, 'logout'])->name('logout');
    Route::get('/updatePasswordPage', [AuthUserController::class, 'showUpdatePasswordForm'])->name('password.update.page');
    Route::put('/passwordUpdate', [AuthUserController::class, 'updatePassword'])->name('password.update');
    Route::put('/password', [AuthUserController::class, 'updatePassword'])->name('password.update.compat');
});

Route::middleware(['session.auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/studentDashboard/{id?}', fn () => redirect()->route('student.dashboard'))->name('studentDashboard');
});

Route::middleware(['session.auth', 'role:teacher'])->group(function () {
    Route::get('/teacher/dashboard', [TeachersController::class, 'dashboard'])->name('teacher.dashboard');
});

Route::get('/home', function () {
    return view('welcome');
})->name('home');

Route::get('/add', [CalculateController::class, 'add'])->name('calculate.add');
Route::get('/subtract', [CalculateController::class, 'subtract'])->name('calculate.subtract');
Route::get('/multiply', [CalculateController::class, 'multiply'])->name('calculate.multiply');
Route::get('/divide', [CalculateController::class, 'divide'])->name('calculate.divide');
Route::get('/modulo', [CalculateController::class, 'modulo'])->name('calculate.modulo');

Route::middleware(['session.auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [StudentsController::class, 'displayHome'])->name('dashboard');
    Route::get('/accounts/export/pdf', [UserController::class, 'exportPdf'])->name('accounts.export.pdf');
    Route::get('/accounts/export/excel', [UserController::class, 'exportExcel'])->name('accounts.export.excel');
    Route::post('/accounts/{account}/image', [UserController::class, 'storeImage'])->name('accounts.image.store');
    Route::resource('/accounts', UserController::class);
    Route::resource('/teachers', TeachersController::class);
});

Route::get('/welcome/{author}/{systemName}', [PSUController::class, 'welcome'])->name('psu.welcome');
Route::get('/mission', [PSUController::class, 'mission'])->name('mission');
Route::get('/vision', [PSUController::class, 'vision'])->name('vision');
Route::get('/EOMSPolicy', [PSUController::class, 'EOMSPolicy'])->name('EOMSPolicy');

Route::get('/student/{name}/{course}', [PSUController::class, 'student'])->name('student');

Route::middleware(['session.auth', 'role:teacher,admin'])->group(function () {
    Route::get('/studentMgmtHome', [StudentsController::class, 'displayHome'])
        ->name('studentMgmtHome');

    Route::resource('/students', StudentsController::class);
    Route::resource('/degrees', DegreesController::class);
    Route::resource('/courses', CourseController::class);
});

Route::redirect('/users', '/accounts')->name('users.index');
Route::redirect('/studentMgmt', '/students')->name('studentMgmt.index');
Route::redirect('/teacherMgmt', '/teachers')->name('teacherMgmt.index');

Route::get('/greetings', [ClientController::class, 'displayGreetings'])->name('greetings');

Route::view('/about', 'client.aboutUs')->name('about');
Route::view('/profile', 'client.profile')->name('profile');
