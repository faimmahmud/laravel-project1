<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / Frontend Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('home.index');
})->name('home');

// About
Route::get('/about', function () {
    return view('home.about');
})->name('about');

// Contact
Route::get('/contact', function () {
    return view('home.contact');
})->name('contact');

// Contact Form Submit
Route::post('/contact/submit', [FrontendController::class, 'submitContact'])
    ->name('contact.submit');

// Services
Route::get('/services', function () {
    return view('home.service');
})->name('services.index');

// Service Details
Route::get('/services/{slug}', function () {
    return view('home.service-details');
})->name('services.show');

// Appointment
Route::get('/appointment', function () {
    return view('home.appointment');
})->name('appointment');

// Pricing  ✅ NEW
Route::get('/pricing', function () {
    return view('home.pricing');
})->name('pricing');

// News
Route::get('/news', [FrontendController::class, 'newsIndex'])
    ->name('news.index');

Route::get('/news/{slug}', [FrontendController::class, 'showNews'])
    ->name('news.show');


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::delete('/admin/contact/{id}', [AdminController::class, 'destroyContact'])
        ->name('admin.contact.destroy');
});


/*
|--------------------------------------------------------------------------
| Manager
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:manager'])->group(function () {

    Route::get('/manager/dashboard', [ManagerController::class, 'dashboard'])
        ->name('manager.dashboard');
});


/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/user/dashboard', [UserController::class, 'dashboard'])
        ->name('user.dashboard');

    // Route::post('/product-category/ajax', [ProductCatagoryAjaxController::class, 'handleAjax']);

});


require __DIR__ . '/auth.php';
