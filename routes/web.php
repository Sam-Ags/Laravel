<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
    Route::get('/hospitals', [PatientController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/{hospital}/doctors', [PatientController::class, 'doctors'])->name('doctors');
    Route::get('/appointments/create', [PatientController::class, 'createAppointment'])->name('appointments.create');
    Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('appointments.store');
    Route::post('/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
});

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    Route::get('/appointments', [DoctorController::class, 'appointments'])->name('appointments');
    Route::get('/availabilities', [DoctorController::class, 'availabilities'])->name('availabilities');
    Route::post('/availabilities', [DoctorController::class, 'storeAvailability'])->name('availabilities.store');
    Route::post('/availabilities/{availability}/delete', [DoctorController::class, 'deleteAvailability'])->name('availabilities.delete');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('hospitals');
    Route::post('/hospitals', [AdminController::class, 'storeHospital'])->name('hospitals.store');
    Route::post('/hospitals/{hospital}/delete', [AdminController::class, 'deleteHospital'])->name('hospitals.delete');
    Route::get('/doctors', [AdminController::class, 'doctors'])->name('doctors');
    Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('doctors.store');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});
