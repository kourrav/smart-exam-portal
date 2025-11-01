<?php
// routes/web.php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\CourseExamController;

use App\Http\Controllers\Admin\AdminCourseAssignmentController;
use App\Http\Controllers\Admin\AdminExamDateController;

use App\Http\Controllers\Frontend\AuthController as FrontendAuthController;
use App\Http\Controllers\Frontend\DashboardController as StudentDashboardController;
use App\Http\Controllers\Frontend\ProfileController as StudentProfileController;
use App\Http\Controllers\Frontend\StudentCourseController;

use App\Http\Controllers\Frontend\CourseController as StudentCourse;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\StudentPurchaseController;
use App\Http\Controllers\Frontend\ExamRegistrationController;
use App\Http\Controllers\Frontend\StripeWebhookController;


use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return redirect()->route('student.login');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Panel root
    Route::get('/', function () {
        return redirect()->route('admin.login');
    });
    // Admin Guest Routes (Login)
    Route::middleware('admin.guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login']);
    });

    // Admin Authenticated Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile/update', [AdminProfileController::class, 'update'])->name('profile.update');

        // Admin Users Management (Super Admin & Manager)
        Route::resource('users', UserController::class);
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])
            ->name('users.reset-password');

        // Students Management
        Route::resource('students', AdminStudentController::class);

        Route::resource('roles', AdminRoleController::class);

        // Categories Management
        Route::resource('categories', CategoryController::class);   
        Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
    

        // Courses Management
        Route::resource('courses', CourseController::class);  
        Route::patch('courses/{course}/toggle', [CourseController::class, 'toggle'])->name('courses.toggle');


        Route::get('purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');        
        Route::get('students/{student}/purchases', [PurchaseController::class, 'studentPurchases'])->name('students.purchases');

        Route::get('courses/{course}/exams', [CourseExamController::class,'index'])->name('admin.courses.exams.index');
        Route::get('courses/{course}/exams/create', [CourseExamController::class,'create'])->name('admin.courses.exams.create');
        Route::post('courses/{course}/exams', [CourseExamController::class,'store'])->name('admin.courses.exams.store');
        Route::delete('courses/{course}/exams/{examDate}', [CourseExamController::class,'destroy'])->name('admin.courses.exams.destroy');

          
       
        // Course-specific exam management        
        Route::get('course-assignments', [AdminCourseAssignmentController::class, 'index'])->name('course.assignments');
        Route::post('course-assignments/assign', [AdminCourseAssignmentController::class, 'assign'])->name('course.assign');
        Route::post('course-assignments/{course}/detach/{student}', [AdminCourseAssignmentController::class, 'detach'])->name('course.detach');


        // Exam Dates
        Route::get('exam-dates', [AdminExamDateController::class, 'index'])->name('exam.index');
        Route::post('exam-dates', [AdminExamDateController::class, 'store'])->name('exam.store');
        Route::post('exam-dates/{examDate}', [AdminExamDateController::class, 'destroy'])->name('exam.destroy');
        Route::post('exam-dates/{examDate}/toggle', [AdminExamDateController::class, 'toggleStatus'])->name('exam.toggle');
        Route::get('exam-dates/{id}/students', [AdminExamDateController::class, 'showStudents'])->name('exam.students');

    });
});

// Frontend/Student Routes
Route::prefix('student')->name('student.')->group(function () {
    // Panel root
    Route::get('/', function () {
        return redirect()->route('student.login');
    });
    // Student Guest Routes (Login & Register)
    Route::middleware('guest')->group(function () {
        Route::get('login', [FrontendAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [FrontendAuthController::class, 'login']);
        Route::get('register', [FrontendAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [FrontendAuthController::class, 'register']);
    });
  
        

    // Student Authenticated Routes
    Route::middleware(['auth', 'student'])->group(function () {
        Route::get('dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [FrontendAuthController::class, 'logout'])->name('logout');

        // Profile Management
        Route::get('profile/edit', [StudentProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile/update', [StudentProfileController::class, 'update'])->name('profile.update');
        Route::get('profile/change-password', [StudentProfileController::class, 'changePassword'])
            ->name('profile.change-password');
        Route::put('profile/update-password', [StudentProfileController::class, 'updatePassword'])
            ->name('profile.update-password');

        Route::get('all-courses', [StudentCourse::class, 'index'])->name('all.courses');
        Route::get('all-courses/{course:slug}', [StudentCourse::class, 'show'])->name('all.courses.show'); // /courses/{slug}
        
        // Course Purchase Flow
        Route::get('courses/{course}/purchase', [CheckoutController::class, 'showPurchaseOptions'])->name('courses.purchase');
        Route::post('courses/{course}/buy-now', [CheckoutController::class, 'dummyPay'])->name('courses.buy-now');
        Route::post('courses/{course}/buy-stripe', [CheckoutController::class, 'createStripeSessionRedirect'])->name('courses.buy-stripe');
        

        Route::get('my-purchases', [StudentPurchaseController::class, 'index'])->name('my-purchases');
        Route::get('my-purchases/{purchase}', [StudentPurchaseController::class, 'show'])->name('my-purchases.show');
        Route::get('my-purchases-success', [StudentPurchaseController::class, 'stripeSuccess'])->name('my-purchases.success');

        Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');
    
        // My Courses
        Route::get('my-courses', [StudentCourseController::class, 'index'])->name('my-courses');
        Route::get('my-courses/{course}/view', [StudentCourseController::class, 'view'])->name('my-courses.view');
        Route::get('my-courses/{course}/exam-date', [StudentCourseController::class, 'chooseExam'])->name('my-courses.exams');

        Route::get('my-exams', [ExamRegistrationController::class, 'myExams'])->name('my-exams');
        Route::get('my-exams/courses/{course}/exams', [ExamRegistrationController::class, 'index'])->name('exams.index');    
        Route::post('my-exams/courses/{course}/register', [ExamRegistrationController::class, 'register'])->name('exams.register');
  
    });
});