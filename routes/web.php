<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HandwritingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])
    ->middleware(['nospam', 'throttle:forms'])->name('courses.enroll');
Route::get('/enroll/thank-you', [CourseController::class, 'thanks'])->name('courses.thanks');

Route::get('/teach', [TeacherController::class, 'landing'])->name('teach');
Route::get('/teach/publish', [TeacherController::class, 'create'])->name('teach.create');
Route::post('/teach/publish', [TeacherController::class, 'store'])
    ->middleware(['nospam', 'throttle:forms'])->name('teach.store');
Route::get('/teach/promote', [TeacherController::class, 'promoteIndex'])->name('teach.promote');
Route::get('/courses/{course}/promote', [TeacherController::class, 'promoteForm'])->name('promote.create');
Route::post('/courses/{course}/promote', [TeacherController::class, 'promoteStore'])
    ->middleware(['nospam', 'throttle:forms'])->name('promote.store');

Route::get('/handwriting', [HandwritingController::class, 'index'])->name('handwriting.index');
Route::get('/handwriting/category/{category}', [HandwritingController::class, 'category'])->name('handwriting.category');
Route::get('/handwriting/custom', [HandwritingController::class, 'custom'])->name('handwriting.custom');
Route::get('/handwriting/{sheet}', [HandwritingController::class, 'practice'])->name('handwriting.practice');
Route::get('/handwriting/{sheet}/print', [HandwritingController::class, 'print'])->name('handwriting.print');
Route::post('/handwriting/{sheet}/done', [HandwritingController::class, 'done'])
    ->middleware('throttle:30,1')->name('handwriting.done');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendMessage'])
    ->middleware(['nospam', 'throttle:forms'])->name('contact.send');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

/*
|--------------------------------------------------------------------------
| Admin dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:login');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('courses', Admin\CourseController::class)->except('show');
        Route::patch('courses/{course}/toggle-status', [Admin\CourseController::class, 'toggleStatus'])->name('courses.toggle-status');
        Route::patch('courses/{course}/toggle-featured', [Admin\CourseController::class, 'toggleFeatured'])->name('courses.toggle-featured');

        Route::get('categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('enrollments', [Admin\EnrollmentController::class, 'index'])->name('enrollments.index');
        Route::get('enrollments/export', [Admin\EnrollmentController::class, 'export'])->name('enrollments.export');
        Route::get('enrollments/{enrollment}', [Admin\EnrollmentController::class, 'show'])->name('enrollments.show');
        Route::patch('enrollments/{enrollment}', [Admin\EnrollmentController::class, 'update'])->name('enrollments.update');
        Route::delete('enrollments/{enrollment}', [Admin\EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

        Route::get('teachers', [Admin\TeacherController::class, 'index'])->name('teachers.index');
        Route::get('teachers/{teacher}', [Admin\TeacherController::class, 'show'])->name('teachers.show');
        Route::put('teachers/{teacher}', [Admin\TeacherController::class, 'update'])->name('teachers.update');

        Route::get('submissions', [Admin\SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('submissions/{submission}', [Admin\SubmissionController::class, 'show'])->name('submissions.show');
        Route::put('submissions/{submission}', [Admin\SubmissionController::class, 'update'])->name('submissions.update');
        Route::post('submissions/{submission}/publish', [Admin\SubmissionController::class, 'publish'])->name('submissions.publish');

        Route::get('promotions', [Admin\PromotionController::class, 'index'])->name('promotions.index');
        Route::get('promotions/{promotion}', [Admin\PromotionController::class, 'show'])->name('promotions.show');
        Route::patch('promotions/{promotion}', [Admin\PromotionController::class, 'update'])->name('promotions.update');

        Route::post('notes', [Admin\NoteController::class, 'store'])->name('notes.store');
        Route::delete('notes/{note}', [Admin\NoteController::class, 'destroy'])->name('notes.destroy');
        Route::get('follow-ups', [Admin\NoteController::class, 'followUps'])->name('followups');

        Route::resource('practice-categories', Admin\PracticeCategoryController::class)->except('show')
            ->parameters(['practice-categories' => 'practiceCategory']);
        Route::resource('practice-sheets', Admin\PracticeSheetController::class)->except('show')
            ->parameters(['practice-sheets' => 'practiceSheet']);

        Route::get('content', [Admin\ContentController::class, 'edit'])->name('content.edit');
        Route::put('content', [Admin\ContentController::class, 'update'])->name('content.update');
        Route::post('testimonials', [Admin\ContentController::class, 'storeTestimonial'])->name('testimonials.store');
        Route::delete('testimonials/{testimonial}', [Admin\ContentController::class, 'destroyTestimonial'])->name('testimonials.destroy');

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}', [Admin\MessageController::class, 'markRead'])->name('messages.read');

        Route::get('notifications', [Admin\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/read-all', [Admin\NotificationController::class, 'readAll'])->name('notifications.read-all');
        Route::get('notifications/{id}', [Admin\NotificationController::class, 'open'])->name('notifications.open');

        Route::get('settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings/password', [Admin\SettingsController::class, 'password'])->name('settings.password');
        Route::post('settings/users', [Admin\SettingsController::class, 'storeUser'])->name('settings.users.store');
        Route::patch('settings/users/{user}', [Admin\SettingsController::class, 'toggleUser'])->name('settings.users.toggle');
    });
});
