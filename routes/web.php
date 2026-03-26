<?php

use App\Http\Controllers\Admin\OfficerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\PostTypeController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\OverviewController;
use App\Http\Controllers\PhotoAlbumController;
use UniSharp\LaravelFilemanager\Lfm;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\ActivityTypeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\RewardsDisciplineController;

/* Public route */

Route::get('/', fn() => redirect()->route('home'));

/* Authentication */
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* Publicly accessible viewing routes */
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Overview routes
Route::prefix('overview')->name('overview.')->group(function () {
    Route::get('/loi-noi-dau', [OverviewController::class, 'introduction'])->name('introduction');
    Route::get('/lich-su-hinh-thanh', [OverviewController::class, 'history'])->name('history');
    Route::get('/chuc-nang-nhiem-vu', [OverviewController::class, 'functions'])->name('functions');
});

// Posts
Route::get('/posts', [PostController::class, 'userIndex'])->name('posts.index');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

// Photos
Route::get('photo-albums', [PhotoAlbumController::class, 'index'])->name('photo-albums.index');
Route::get('photo-albums/{photoAlbum}', [PhotoAlbumController::class, 'show'])->name('photo-albums.show');

// Activities
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/activities/{slug}', [ActivityController::class, 'show'])->name('activities.show');

// Officers
Route::get('officer/index', [OfficerController::class, 'index'])->name('officer.index');
Route::get('officer/{id}', [OfficerController::class, 'show'])->name('officer.show');

//Sơ đồ tổ chức
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

/* Protected routes */
Route::middleware('auth')->group(function () {

    /* Admin routes */
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            // Trang thêm nhân viên (blade add-employee)
            Route::get('/employees/create', function () {
                return view('pages.add-employee');
            })->name('employees.create');

            // Posts
            Route::resource('post-types', PostTypeController::class);
            Route::resource('posts', PostController::class);
            Route::resource('officer', OfficerController::class);
            Route::delete('/officer/{officer}/serve/{serve}', [OfficerController::class, 'destroyServe'])
                ->name('officer.serve.destroy');
            Route::resource('positions', PositionController::class);
            Route::resource('departments', DepartmentController::class);
            Route::resource('activities', AdminActivityController::class);
            Route::resource('activity-types', ActivityTypeController::class);
            Route::resource('photo-albums', PhotoAlbumController::class);

            //lấy danh sách cán bộ cấp cao hơn dựa vào chức danh
            Route::get('/officers/higher-ups/{position_id}', [OfficerController::class, 'getOfficersHigher'])
                ->name('officers.get-officers-higher');

            Route::get('/rewards-disciplines', [RewardsDisciplineController::class, 'index'])
                ->name('rewards-disciplines.index');
        });

    // Overview Admin routes (config)
    Route::prefix('overview')->name('overview.')->group(function () {
        Route::middleware('role:admin')->group(function () {
            Route::get('/config/loi-noi-dau', [OverviewController::class, 'configIntroduction'])
                ->name('config.introduction');

            Route::get('/config/lich-su-hinh-thanh', [OverviewController::class, 'configHistory'])
                ->name('config.history');

            Route::get('/config/chuc-nang-nhiem-vu', [OverviewController::class, 'configFunctions'])
                ->name('config.functions');

            // POST routes để update - sử dụng đúng name pattern
            Route::post('/update/loi-noi-dau', [OverviewController::class, 'updateIntroduction'])
                ->name('update.introduction');

            Route::post('/update/lich-su-hinh-thanh', [OverviewController::class, 'updateHistory'])
                ->name('update.history');

            Route::post('/update/chuc-nang-nhiem-vu', [OverviewController::class, 'updateFunctions'])
                ->name('update.functions');
        });
    });

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.change-password');

    Route::group(['prefix' => 'laravel-filemanager'], function () {
        Lfm::routes();
    });
});
