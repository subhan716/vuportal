<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AchieverController as AdminAchieverController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FacultyController as AdminFacultyController;
use App\Http\Controllers\Admin\ImportantDateController as AdminImportantDateController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\SuccessStoryController as AdminSuccessStoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdmissionsController;
use App\Http\Controllers\CampusLifeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SearchController;
use App\Models\ImportantDate;
use App\Services\StoryArchive;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/admissions', [AdmissionsController::class, 'index'])->name('admissions');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::prefix('campus-life')->name('campus.')->group(function () {
    Route::get('/tours/{campus}', [CampusLifeController::class, 'tour'])->name('tour');
    Route::get('/faculty', [CampusLifeController::class, 'faculty'])->name('faculty');
    Route::get('/facilities', [CampusLifeController::class, 'facilities'])->name('facilities');
    Route::get('/gold-medalists', [CampusLifeController::class, 'goldMedalists'])->name('gold-medalists');
    Route::get('/position-holders', [CampusLifeController::class, 'positionHolders'])->name('position-holders');
    Route::get('/gallery', [CampusLifeController::class, 'gallery'])->name('gallery');
    Route::get('/events/{slug}', [CampusLifeController::class, 'event'])->name('event');
});

Route::get('/programs/{slug}', [ProgramController::class, 'show'])->name('programs.show');

Route::get('/about/{section}', [AboutController::class, 'page'])->name('about.page');

Route::get('/success-stories/{slug}', function (string $slug) {
    $stories = StoryArchive::all();
    abort_unless(isset($stories[$slug]), 404);

    return view('pages.success_stories.show', [
        'slug' => $slug,
        'story' => $stories[$slug],
        'allStories' => $stories,
        'importantDates' => ImportantDate::active()->get(),
    ]);
})->name('success-stories.show');

// Legacy .html redirects
Route::redirect('/index.html', '/', 301);
Route::redirect('/other_page/contact.html', '/contact', 301);
Route::redirect('/other_page/about/1_welcome_message.html', '/about/welcome', 301);
Route::redirect('/other_page/about/2_CEO_message.html', '/about/ceo-message', 301);
Route::redirect('/other_page/about/3_afflicitation.html', '/about/affiliations', 301);
Route::redirect('/other_page/about/5-harassment-woment.html', '/about/harassment-policy', 301);
Route::redirect('/other_page/campus_life/1_rc-tour.html', '/campus-life/tours/railway-road', 301);
Route::redirect('/other_page/campus_life/2_sc-tour.html', '/campus-life/tours/shahabpura', 301);
Route::redirect('/other_page/campus_life/3_Rstaff.html', '/campus-life/faculty', 301);
Route::redirect('/other_page/campus_life/11_campus_facilities.html', '/campus-life/facilities', 301);
Route::redirect('/other_page/campus_life/12_gold_medalist.html', '/campus-life/gold-medalists', 301);
Route::redirect('/other_page/campus_life/13_position_holder.html', '/campus-life/position-holders', 301);
Route::redirect('/other_page/academic-program/1_it-office.html', '/programs/it-office', 301);
Route::redirect('/other_page/academic-program/2_web-designing.html', '/programs/web-designing', 301);
Route::redirect('/other_page/academic-program/3_graphic_design.html', '/programs/graphic-design', 301);
Route::redirect('/other_page/academic-program/4_advance_hardware.html', '/programs/advance-hardware', 301);
Route::redirect('/other_page/academic-program/5_networking_plus.html', '/programs/networking-plus', 301);
Route::redirect('/other_page/academic-program/6_CCNA.html', '/programs/ccna', 301);
Route::redirect('/other_page/academic-program/7_peach_tree.html', '/programs/peachtree', 301);
Route::redirect('/other_page/academic-program/8_import_&_ export.html', '/programs/import-export', 301);
Route::redirect('/other_page/academic-program/9_IELTS.html', '/programs/ielts', 301);
Route::redirect('/other_page/success_stories/ahmedhabib.html', '/success-stories/ahmed-habib', 301);
Route::redirect('/other_page/success_stories/haroon.html', '/success-stories/haroon', 301);
Route::redirect('/other_page/success_stories/sakeela.html', '/success-stories/sakeela', 301);
Route::redirect('/other_page/success_stories/rashid-ali.html', '/success-stories/rashid-ali', 301);

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

        Route::middleware('admin:super_admin,content_manager')->group(function () {
            Route::resource('sliders', AdminSliderController::class)->except(['show']);
            Route::resource('important-dates', AdminImportantDateController::class)->except(['show']);
            Route::resource('events', AdminEventController::class)->except(['show']);
            Route::delete('/events/photos/{photo}', [AdminEventController::class, 'destroyPhoto'])->name('events.photos.destroy');
            Route::resource('success-stories', AdminSuccessStoryController::class)->except(['show']);
            Route::resource('courses', AdminCourseController::class)->except(['show']);
            Route::post('/courses/{course}/modules', [AdminCourseController::class, 'storeModule'])->name('courses.modules.store');
            Route::delete('/courses/modules/{module}', [AdminCourseController::class, 'destroyModule'])->name('courses.modules.destroy');
            Route::resource('achievers', AdminAchieverController::class)->except(['show']);
            Route::resource('faculty', AdminFacultyController::class)->except(['show']);
        });

        Route::middleware('admin:super_admin,inquiry_officer')->group(function () {
            Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
            Route::get('/inquiries/export', [AdminInquiryController::class, 'exportCsv'])->name('inquiries.export');
            Route::patch('/inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
            Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');
        });

        Route::middleware('admin:super_admin')->group(function () {
            Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
            Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
            Route::resource('users', AdminUserController::class)->except(['show']);
            Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        });
    });
});
