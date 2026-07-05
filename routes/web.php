<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\UserController;
// use App\Http\Controllers\ProductCatagoryAjaxController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / Frontend Routes (আপনার হোমপেজ ও সেকশনের রাউটসমূহ)
|--------------------------------------------------------------------------
*/

// মূল হোমপেজ রাউট
Route::get('/', function () {
    return view('home.index');
})->name('home');

// অ্যাবাউট পেজ রাউট
Route::get('/about', function () {
    return view('home.about');
})->name('about');

// কন্টাক্ট পেজ ভিউ রাউট
Route::get('/contact', function () {
    return view('home.contact');
})->name('contact');

// কন্টাক্ট ও অ্যাপয়েন্টমেন্ট ফরম সাবমিট করার রাউট
Route::post('/contact/submit', [FrontendController::class, 'submitContact'])->name('contact.submit');

// অল সার্ভিস পেজ রাউট
Route::get('/services', function () {
    return view('home.service');
})->name('services.index');

// সার্ভিস ডিটেইলস রাউট
Route::get('/services/{slug}', function () {
    return view('home.service-details');
})->name('services.show');

// অ্যাপয়েন্টমেন্ট পেজ ভিউ রাউট
Route::get('/appointment', function () {
    return view('home.appointment');
})->name('appointment');

// নিউজ বা ব্লগ পেজের রাউটসমূহ
Route::get('/news', [FrontendController::class, 'newsIndex'])->name('news.index');
Route::get('/news/{slug}', [FrontendController::class, 'showNews'])->name('news.show');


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
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    // অ্যাডমিন ড্যাশবোর্ড ভিউ রাউট
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // ড্যাশবোর্ড থেকে রিকোয়েস্ট ডিলিট করার নতুন রাউট
    Route::delete('/admin/contact/{id}', [AdminController::class, 'destroyContact'])->name('admin.contact.destroy');
});

/*
|--------------------------------------------------------------------------
| Manager
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
});

/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');

    // নিচের Controller project-এ নেই, তাই আপাতত comment করা হয়েছে
    // Route::post('/product-category/ajax', [ProductCatagoryAjaxController::class, 'handleAjax']);
});

require __DIR__ . '/auth.php';