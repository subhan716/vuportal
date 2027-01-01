<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AchieverController as AdminAchieverController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ConfirmPasswordController as AdminConfirmPasswordController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DegreeFacultyController as AdminDegreeFacultyController;
use App\Http\Controllers\Admin\DegreeLevelController as AdminDegreeLevelController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FacultyController as AdminFacultyController;
use App\Http\Controllers\Admin\ImportantDateController as AdminImportantDateController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\ListController as AdminListController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SearchController as AdminSearchController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\SuccessStoryController as AdminSuccessStoryController;
use App\Http\Controllers\Admin\TrashController as AdminTrashController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdmissionsController;
use App\Http\Controllers\CampusLifeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SuccessStoryController;
use App\Services\Trash;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/admissions', [AdmissionsController::class, 'index'])->name('admissions');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->withoutMiddleware('web')->name('search.suggestions');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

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

Route::get('/success-stories/{slug}', [SuccessStoryController::class, 'show'])->name('success-stories.show');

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
Route::get('/other_page/campus_life/{page}', [CampusLifeController::class, 'legacyEvent'])->where('page', '[^/]+\.html');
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
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'auth.session', 'admin.limits', 'admin', 'all-or-nothing'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::post('/still-here', [AdminAuthController::class, 'stillHere'])->name('still-here');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/search', AdminSearchController::class)->middleware('throttle:120,1')->name('search');
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile/photo', [AdminProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->middleware('throttle:6,1')->name('profile.password');
        Route::delete('/profile/devices', [AdminProfileController::class, 'signOutOtherDevices'])->name('profile.devices.destroy');
        // Which types of items a person may open is checked by the controller.
        Route::get('/trash', [AdminTrashController::class, 'index'])->name('trash.index');
        Route::patch('/trash/selected', [AdminTrashController::class, 'updateMany'])->name('trash.selected');
        Route::controller(AdminTrashController::class)->prefix('trash/{type}/{id}')->name('trash.')->where(['type' => implode('|', array_keys(Trash::TYPES)), 'id' => '[0-9]+'])->group(function () {
            Route::patch('/', 'restore')->name('restore');
            Route::delete('/', 'destroy')->name('destroy');
        });

        Route::middleware('admin:super_admin,content_manager')->group(function () {
            Route::get('/pages/{page}/{section?}', [AdminPageController::class, 'edit'])->name('pages.edit');
            Route::post('/pages/{page}/{section}/preview', [AdminPageController::class, 'preview'])->middleware('throttle:120,1')->name('pages.preview');
            Route::put('/pages/{page}/{section}', [AdminPageController::class, 'update'])->name('pages.update');
            Route::resource('sliders', AdminSliderController::class)->except(['show']);
            Route::resource('important-dates', AdminImportantDateController::class)->except(['show']);
            Route::controller(AdminListController::class)->prefix('lists/{list}')->name('lists.')->where(['list' => implode('|', array_keys(AdminListController::LISTS)), 'id' => '[0-9]+'])->group(function () {
                Route::put('/order', 'updateOrder')->name('order');
                Route::patch('/selected', 'updateMany')->name('selected');
                Route::patch('/{id}/status', 'updateStatus')->name('status');
                Route::patch('/{id}/top', 'moveToTop')->name('top');
            });
            Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
            Route::resource('events', AdminEventController::class)->except(['show']);
            Route::post('/events/{event}/photos', [AdminEventController::class, 'storePhoto'])->name('events.photos.store');
            Route::put('/events/{event}/cover', [AdminEventController::class, 'updateCover'])->name('events.cover');
            Route::delete('/events/photos/{photo}', [AdminEventController::class, 'destroyPhoto'])->name('events.photos.destroy');
            Route::resource('success-stories', AdminSuccessStoryController::class)->except(['show']);
            Route::resource('courses', AdminCourseController::class)->except(['show']);
            Route::post('/courses/{course}/modules', [AdminCourseController::class, 'storeModule'])->name('courses.modules.store');
            Route::put('/courses/modules/{module}', [AdminCourseController::class, 'updateModule'])->name('courses.modules.update');
            Route::put('/courses/{course}/modules/order', [AdminCourseController::class, 'orderModules'])->name('courses.modules.order');
            Route::delete('/courses/modules/{module}', [AdminCourseController::class, 'destroyModule'])->name('courses.modules.destroy');
            Route::resource('degree-faculties', AdminDegreeFacultyController::class)->except(['show']);
            Route::resource('degree-levels', AdminDegreeLevelController::class)->except(['index', 'show']);
            Route::resource('achievers', AdminAchieverController::class)->except(['show']);
            Route::resource('faculty', AdminFacultyController::class)->except(['show']);
        });

        Route::middleware('admin:super_admin,inquiry_officer')->group(function () {
            Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
            Route::get('/inquiries/export', [AdminInquiryController::class, 'export'])->name('inquiries.export');
            Route::get('/inquiries/check', [AdminInquiryController::class, 'check'])->middleware('throttle:30,1')->name('inquiries.check');
            Route::patch('/inquiries/selected', [AdminInquiryController::class, 'updateMany'])->name('inquiries.selected');
            Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
            Route::patch('/inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
            Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');
        });

        Route::middleware('admin:super_admin')->group(function () {
            Route::get('/confirm-password', [AdminConfirmPasswordController::class, 'show'])->name('password.confirm');
            Route::post('/confirm-password', [AdminConfirmPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.confirm.store');
            // Opening a page needs the password from the last 15 minutes. Saving allows 15 more, so a form that was just opened can be finished.
            Route::middleware('password.confirm:admin.password.confirm,900')->group(function () {
                Route::resource('users', AdminUserController::class)->only(['index', 'create', 'edit']);
            });
            Route::middleware('password.confirm:admin.password.confirm,1800')->group(function () {
                Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');
                Route::resource('users', AdminUserController::class)->only(['store', 'update', 'destroy']);
            });
            Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        });
    });
});
