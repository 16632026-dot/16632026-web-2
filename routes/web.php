<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectsController;
use App\Http\Controllers\RegistrationsController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Models\Teachers; 
use App\Http\Controllers\SubjectRegistController;
use App\Http\Controllers\LoanController;   

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return 'Hello World';
});

//Route::get('students',[StudentController::class, 'index']);

Route::get('about-us/{id}/{name}',[StudentController::class, 'aboutUs']);

Route::get('teachers', function () {
    return Teachers::all();
//เรียกใช้โมเดล Teachers เพื่อดึงข้อมูลทั้งหมดจากตาราง teachers
} );

Route::get('add-students', [StudentController::class, 'addData']);

Route::get('get-students', [StudentController::class, 'getData']);

Route::get('update-students', [StudentController::class, 'updateData']);

Route::get('delete-students', [StudentController::class, 'deleteData']);

Route::prefix('student')->controller(StudentController::class)->group(function (){
    Route::get('/', 'index');
    Route::view('add', 'students.add');
    Route::post('create', 'createStudent');
    Route::get('edit/{id}', 'editStudent');
    Route::post('update/{id}', 'updateStudent');
    Route::get('delete/{id}', 'deleteStudent');
});
Route::get('student', [StudentController::class, 'index']); // หน้า list + search

Route::prefix('subject')->controller(SubjectsController::class)->group(function () 
{
    Route::get('/', 'index')->name('subject.index');
    Route::view('add', 'subjects.subject_add');
    Route::post('create', 'createSubject');
    Route::get('edit/{id}', 'editSubject');
    Route::post('update/{id}', 'updateSubject');
    Route::get('delete/{id}', 'deleteSubject');
});


Route::prefix('regist')->controller(RegistrationsController::class)->group(function()
{
    Route::get('/', 'index');
    Route::view('add', 'registration.registration_add');
    Route::post('create', 'store');
    Route::get('edit/{id}', 'edit')->name('regist.edit');
    Route::post('update/{id}', 'update')->name('regist.update');
 Route::delete('delete/{id}', 'destroy')->name('regist.delete');});

Route::get('/students/{id}', [StudentController::class, 'getStudent']);
Route::get('/subjects/{id}', [SubjectsController::class, 'getSubjects']);

Route::get('student_auth', [StudentAuthController::class, 'showLoginForm']);

// Handle login submit
Route::post('student_auth/login', [StudentAuthController::class, 'login'])
    ->name('student_auth.login.submit');

// Handle logout
Route::post('student_auth/logout', [StudentAuthController::class, 'logout'])
    ->name('student_auth.logout');

// Protected student dashboard (must be logged in as student)
Route::middleware('auth:student')->group(function (){
    Route::get('student_auth/dashboard', [StudentDashboardController::class, 'index'])
        ->name('student_auth.dashboard');
});

Route::get('admin', [AdminAuthController::class, 'index']);
// Route::view('adminAdd/add', 'admin.add');
Route::get('adminAdd/create',[AdminController::class, 'createAdmin']);
Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth:admin')->group(function () {
    Route::get('admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

Route::get('/regist/subject_regist', [SubjectRegistController::class, 'index'])->name('subject_regist.index');

// Route::get('about-us', function () {
//      return view('aboutus');
//  });

// Route::get('details/students', function () {
//     return 'This is a student';
// });

// Route::get('details/teachers', function () {
//     return 'This is a teacher';
// });

// Route::prefix('details')->group(function(){
//     Route::get('students', function () {
//         return 'This is a student';
//     })->name('student-Details');
    
//     Route::get('teachers', function () {
//         return 'This is a teacher';
//     })->name('teacher-Details');;
//     });

//     Route::get('student/{id}/{name}/{mail}',function($id,$name,$mail){
//         return'student number is '.$id.' and name is '.$name.' and mail is '.$mail;
//     }); -->

// Route::get('loan/add', [LoanController::class, 'create'])->name('loan.create');
// Route::post('loan/store', [LoanController::class, 'store'])->name('loan.store');
// Route::get('loan', [LoanController::class, 'index'])->name('loan.index');