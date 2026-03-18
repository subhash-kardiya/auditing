<?php

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\AuthDemoController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherPanelController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/users/{user}/history', [UserController::class, 'history'])
    ->name('users.history');

Route::get('/login', [AuthDemoController::class, 'show'])->name('login');
Route::post('/login/{role}', [AuthDemoController::class, 'login'])->name('demo.login');
Route::post('/logout', [AuthDemoController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin/panel', [AdminPanelController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.panel');

    Route::get('/teacher/panel', [TeacherPanelController::class, 'index'])
        ->middleware('role:teacher')
        ->name('teacher.panel');

    Route::put('/students/{student}', [StudentController::class, 'update'])
        ->middleware('role:admin,teacher')
        ->name('students.update');

    Route::get('/students/{student}/history', [StudentController::class, 'history'])
        ->middleware('role:admin,teacher')
        ->name('students.history');

    Route::post('/students', [StudentController::class, 'store'])
        ->middleware('role:admin,teacher')
        ->name('students.store');
});
