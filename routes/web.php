<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\SystemUserController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\RequirementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// CRUD Resource Routes - Base entities (no dependencies)
Route::resource('rols', RolController::class);
Route::resource('institutions', InstitutionController::class);
Route::resource('requirements', RequirementController::class);

// CRUD Resource Routes - Intermediate entities
Route::resource('system-users', SystemUserController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('guardians', GuardianController::class);

// CRUD Resource Routes - Module & Course
Route::resource('modules', ModuleController::class);
Route::resource('courses', CourseController::class);

// CRUD Resource Routes - Student & Grades
Route::resource('students', StudentController::class);
Route::resource('grades', GradeController::class);

// CRUD Resource Routes - Enrollment (depends on all above)
Route::resource('enrollments', EnrollmentController::class);
