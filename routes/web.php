<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;

// Điều hướng trang chủ về trang login
Route::get('/', function () { return redirect()->route('login'); });

// BÀI 1: Đăng nhập & Đăng ký
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// BÀI 2: Quản lý lớp học (CRUD)
Route::resource('classrooms', ClassroomController::class)->middleware('auth');