<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// controller người dùng
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ForgotPasswordController;

// controller admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\StudentManagerController;
use App\Http\Controllers\Admin\RegistrationManagerController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;

// các route public
// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');

// Các trang giới thiệu & thông tin
Route::get('/gioithieu', [HomeController::class, 'showIntro'])->name('page.intro');
Route::get('/tailieu', [HomeController::class, 'showDocuments'])->name('page.documents');
Route::get('/thoikhoabieu', [HomeController::class, 'showSchedule'])->name('page.schedule');
Route::get('/khoahoc', [HomeController::class, 'showAllCourses'])->name('page.courses');

// Chức năng Xác thực (Auth)
Route::get('/dangnhap', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/dangnhap', [AuthController::class, 'login'])->name('login.post');
Route::get('/dangxuat', [AuthController::class, 'logout'])->name('logout');

// Đăng ký Tài khoản (User)
Route::get('/dangky', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/dangky', [AuthController::class, 'register'])->name('register.post');

// Quên mật khẩu
Route::get('/quenmatkhau', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/quenmatkhau/send', [ForgotPasswordController::class, 'sendCode'])->name('password.send');
Route::post('/quenmatkhau/verify', [ForgotPasswordController::class, 'verifyCode'])->name('password.verify');
Route::post('/quenmatkhau/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

// các route dành cho học viên, lưu ý: đăng nhập mới xem được
Route::middleware(['auth'])->group(function () {
    
    // Trang Form Đăng ký học
    Route::get('/dangkyhoc', [RegistrationController::class, 'create'])->name('registration.create');
    Route::post('/dangkyhoc', [RegistrationController::class, 'store'])->name('registration.store');

    // Xem lịch sử học tập
    Route::get('/khoahoccuatoi', [StudentController::class, 'myCourses'])->name('student.myCourses');

    // Quản lý hồ sơ cá nhân
    Route::get('/hosocanhan', [StudentController::class, 'editProfile'])->name('student.profile');
    Route::post('/hosocanhan', [StudentController::class, 'updateProfile'])->name('student.updateProfile');
});

// các route cho admin, lưu ý: phải là admin thì mới vào được
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Các chức năng quản lý (CRUD)
    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentManagerController::class)->only(['index', 'destroy']);
    Route::resource('registrations', RegistrationManagerController::class)->only(['index', 'destroy']);
    
    // Các chức năng bổ sung
    Route::resource('classes', ClassController::class);
    Route::resource('timetables', TimetableController::class);
    Route::resource('exams', ExamController::class);
    Route::resource('announcements', AnnouncementController::class);
    Route::resource('users', UserController::class);
    // duyệt khóa học
    Route::put('/registrations/{id}/approve', [RegistrationManagerController::class, 'approve'])->name('registrations.approve');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/update', [SettingController::class, 'update'])->name('settings.update');
});

Route::post('/huydangky/{id}', [App\Http\Controllers\RegistrationController::class, 'cancel'])->name('registration.cancel');
