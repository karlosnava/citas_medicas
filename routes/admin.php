<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('/roles', RoleController::class)->names('roles');
Route::resource('/users', UserController::class)->names('users');
Route::resource('/patients', PatientController::class)->only(['index', 'edit', 'update'])->names('patients');
Route::resource('/doctors', DoctorController::class)->only(['index', 'edit', 'update'])->names('doctors');
Route::get('/doctors/{doctor}/schedules', [DoctorController::class, 'schedules'])->name('doctors.schedules');

Route::resource('/appointments', AppointmentController::class)->except(['store', 'update'])->names('appointments');
Route::get('appointments/{appointment}/consultation', [AppointmentController::class, 'consultation'])->name('appointments.consultation');

Route::get('calendar', CalendarController::class)->name('calendar.index');
