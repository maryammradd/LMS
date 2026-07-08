<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

// -------------------
// Controllers
// -------------------
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;

use App\Http\Controllers\Frontend\User\CourseController as FrontCourseController;
use App\Http\Controllers\Frontend\User\CertificateController;
use App\Http\Controllers\Frontend\User\ContactController;
use App\Http\Controllers\Frontend\User\AttemptController;
use App\Http\Controllers\Frontend\User\ModuleController;
use App\Http\Controllers\Frontend\User\DiscussionController;
use App\Http\Controllers\Frontend\User\DiscussionReplyController;
use App\Http\Controllers\Frontend\User\ModuleChatController;
use App\Http\Controllers\Frontend\User\NotificationController;

use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\QuizController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\Instructor\ModuleController as InstructorModuleController;

// -------------------
// Public Routes
// -------------------
Route::get('/', fn() => view('frontend.index'))->name('index');

Route::get('/login', fn() => view('frontend.auth.login'))->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.submit');

Route::get('/register', fn() => view('frontend.auth.register'))->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.submit');

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// -------------------
// Authenticated Routes
// -------------------
Route::middleware('auth')->group(function () {

    // Redirect dashboard based on role
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'instructor') return redirect()->route('instructor.dashboard');
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    // -------------------
    // Frontend User Routes
    // -------------------
    Route::prefix('user')->name('user.')->group(function () {

        // Dashboard
        Route::get('/dashboard', [FrontCourseController::class, 'myCourses'])->name('dashboard');

        // Courses
        Route::get('/courses', [FrontCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}', [FrontCourseController::class, 'show'])->name('courses.show');
        Route::post('/courses/{course}/enroll', [FrontCourseController::class, 'enroll'])->name('courses.enroll');
        Route::post('/courses/{course}/unenroll', [FrontCourseController::class, 'unenroll'])->name('courses.unenroll');
        Route::post('/courses/{course}/complete', [FrontCourseController::class, 'complete'])->name('courses.complete');

        // Modules
        Route::post('/modules/{module}/complete', [FrontCourseController::class, 'completeModule'])->name('modules.complete');

        // Certificates
        Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');

        // Contact
        Route::get('/contact', [ContactController::class, 'index'])->name('contact');
        Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

        // -------------------
        // User Quiz Attempts
        // -------------------
        Route::prefix('quizzes')->name('quizzes.')->group(function () {
            Route::get('{quiz}/start', [AttemptController::class, 'start'])->name('start');
            Route::post('attempts/{attempt}/save-answer', [AttemptController::class, 'saveAnswer'])->name('save-answer');
            Route::post('attempts/{attempt}/submit', [AttemptController::class, 'submit'])->name('submit');
            Route::get('attempts/{attempt}/result', [AttemptController::class, 'result'])->name('result');
            Route::get('attempts/{attempt}', [AttemptController::class, 'show'])->name('show');
        });

        // Discussions & Replies
        Route::prefix('courses/{course}/discussions')->name('discussions.')->group(function () {
            Route::get('/', [DiscussionController::class, 'index'])->name('index');
            Route::post('/', [DiscussionController::class, 'store'])->name('store');
            Route::post('/{discussion}/reply', [DiscussionReplyController::class, 'store'])->name('reply.store');
        });

        // Module Chat
        Route::prefix('modules/{module}/chat')->name('modules.chat.')->group(function () {
            Route::get('/', [ModuleChatController::class, 'index'])->name('index');
            Route::post('/', [ModuleChatController::class, 'store'])->name('store');
        });

    });

    // -------------------
    // Admin Routes
    // -------------------
    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::resource('courses', AdminCourseController::class);
            Route::resource('instructors', InstructorController::class)->except(['show']);
            Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        });

    // -------------------
    // Instructor Routes
    // -------------------
    Route::middleware(['role:instructor'])
        ->prefix('instructor')
        ->name('instructor.')
        ->group(function () {

            Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');

            // Courses
            Route::resource('courses', InstructorCourseController::class);

            // Quizzes
            Route::resource('quizzes', QuizController::class)->except(['show']);
            Route::get('quizzes/{quiz}/questions/create', [QuizController::class, 'createQuestion'])->name('quizzes.questions.create');
            Route::post('quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
            Route::post('quizzes/{quiz}/publish', [QuizController::class, 'publish'])->name('quizzes.publish');

            // Questions
            Route::put('questions/{question}', [App\Http\Controllers\Instructor\QuestionController::class, 'update'])->name('questions.update');
            Route::get('questions/{question}/delete', [App\Http\Controllers\Instructor\QuestionController::class, 'destroy'])->name('questions.delete');

            // Lessons under Modules
            Route::get('/modules/{module}/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
            Route::post('/modules/{module}/lessons', [LessonController::class, 'store'])->name('lessons.store');
            Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
            Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
            Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');

            // Modules under Courses
            Route::get('/courses/{course}/modules/create', [ModuleController::class, 'create'])->name('modules.create');
            Route::post('/courses/{course}/modules', [ModuleController::class, 'store'])->name('modules.store');
            Route::get('/modules/{module}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
            Route::put('/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
            Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
            Route::get('/courses/{course}/modules', [InstructorModuleController::class, 'index'])->name('modules.index');
        });

});

// -------------------
// Broadcast Channels
// -------------------
Broadcast::channel('course.{courseId}', function ($user, $courseId) {
    return true;
});

Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
