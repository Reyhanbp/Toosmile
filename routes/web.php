<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DoctorPageSettingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServicePageSettingController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PromotionPageSettingController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ArticlePageSettingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewPageSettingController;
use App\Http\Controllers\AboutPageSettingController;
use App\Http\Controllers\BookingPageSettingController;
use App\Http\Controllers\HomePageSettingController;
use App\Http\Controllers\AuthPageSettingController;


// Locale Switch Route
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// frontend pages
Route::get('/', [FrontController::class, 'index'])->name('front.index');

// Halaman Fitur Terpisah
Route::get('/layanan', [FrontController::class, 'layanan'])->name('front.layanan');
Route::get('/dokter', [FrontController::class, 'dokter'])->name('front.dokter');
Route::get('/artikel', [FrontController::class, 'artikel'])->name('front.artikel');
Route::get('/artikel/{slug}', [FrontController::class, 'showArticle'])->name('front.artikel.show');
Route::get('/promosi', [FrontController::class, 'promosi'])->name('front.promosi');
Route::get('/ulasan', [FrontController::class, 'ulasan'])->name('front.ulasan');
Route::get('/about', [FrontController::class, 'about'])->name('front.about');
Route::get('/booking', [FrontController::class, 'booking'])->name('front.booking');
Route::get('/booking/available-slots', [BookingController::class, 'availableSlots'])->name('front.booking.slots');
Route::post('/booking', [BookingController::class, 'store'])->name('front.booking.store');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/setting-homepage', [HomePageSettingController::class, 'edit'])->name('admin-homepage-settings.edit');
    Route::put('/setting-homepage', [HomePageSettingController::class, 'update'])->name('admin-homepage-settings.update');
    Route::get('/setting-auth', [AuthPageSettingController::class, 'edit'])->name('admin-auth-settings.edit');
    Route::put('/setting-auth', [AuthPageSettingController::class, 'update'])->name('admin-auth-settings.update');
    Route::get('/data-booking', [BookingController::class, 'index'])->name('admin-bookings.index');
    Route::get('/setting-booking', [BookingPageSettingController::class, 'edit'])->name('admin-booking-settings.edit');
    Route::put('/setting-booking', [BookingPageSettingController::class, 'update'])->name('admin-booking-settings.update');
    Route::get('/setting-dokter', [DoctorPageSettingController::class, 'edit'])->name('admin-doctor-settings.edit');
    Route::put('/setting-dokter', [DoctorPageSettingController::class, 'update'])->name('admin-doctor-settings.update');
    Route::get('/setting-layanan', [ServicePageSettingController::class, 'edit'])->name('admin-service-settings.edit');
    Route::put('/setting-layanan', [ServicePageSettingController::class, 'update'])->name('admin-service-settings.update');
    Route::get('/setting-promosi', [PromotionPageSettingController::class, 'edit'])->name('admin-promotion-settings.edit');
    Route::put('/setting-promosi', [PromotionPageSettingController::class, 'update'])->name('admin-promotion-settings.update');
    Route::get('/setting-artikel', [ArticlePageSettingController::class, 'edit'])->name('admin-article-settings.edit');
    Route::put('/setting-artikel', [ArticlePageSettingController::class, 'update'])->name('admin-article-settings.update');
    Route::get('/setting-ulasan', [ReviewPageSettingController::class, 'edit'])->name('admin-review-settings.edit');
    Route::put('/setting-ulasan', [ReviewPageSettingController::class, 'update'])->name('admin-review-settings.update');
    Route::get('/setting-about', [AboutPageSettingController::class, 'edit'])->name('admin-about-settings.edit');
    Route::put('/setting-about', [AboutPageSettingController::class, 'update'])->name('admin-about-settings.update');
    Route::resource('admin-users', AdminUserController::class)
        ->parameters(['admin-users' => 'admin_user'])
        ->except('show');
    Route::resource('data-dokter', DoctorController::class)
        ->names('admin-doctors')
        ->parameters(['data-dokter' => 'doctor'])
        ->except('show');
    Route::resource('data-layanan', ServiceController::class)
        ->names('admin-services')
        ->parameters(['data-layanan' => 'service'])
        ->except('show');
    Route::resource('data-promosi', PromotionController::class)
        ->names('admin-promotions')
        ->parameters(['data-promosi' => 'promotion'])
        ->except('show');
    Route::resource('data-artikel', ArticleController::class)
        ->names('admin-articles')
        ->parameters(['data-artikel' => 'article'])
        ->except('show');
    Route::resource('data-category', CategoryController::class)
        ->names('admin-categories')
        ->parameters(['data-category' => 'category'])
        ->except('show');
    Route::resource('data-ulasan', ReviewController::class)
        ->names('admin-reviews')
        ->parameters(['data-ulasan' => 'review'])
        ->except('show');
});

// calender pages
Route::get('/calendar', function () {
    return view('pages.calender', ['title' => 'Calendar']);
})->name('calendar');

// profile pages
Route::middleware('auth')->group(function () {
    Route::get('/profile', fn () => view('pages.profile', ['title' => 'Profile']))->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// form pages
Route::get('/form-elements', function () {
    return view('pages.form.form-elements', ['title' => 'Form Elements']);
})->name('form-elements');

// tables pages
Route::get('/basic-tables', function () {
    return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
})->name('basic-tables');

// pages

Route::get('/blank', function () {
    return view('pages.blank', ['title' => 'Blank']);
})->name('blank');

// error pages
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// chart pages
Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');


// authentication pages
Route::redirect('/signin', '/login')->name('signin');

Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

// ui elements pages
Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badges', ['title' => 'Badges']);
})->name('badges');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/image', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');






