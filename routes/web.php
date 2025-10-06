<?php

use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SupervisorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\minController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[minController::class,'index'])->name('index');
Route::resource('user', UserController::class);
Route::resource('supervisor', SupervisorController::class);
Route::resource('student', StudentController::class);
Route::resource('department', DepartmentController::class);
Route::resource('group', GroupController::class);
Route::resource('project', ProjectController::class);
