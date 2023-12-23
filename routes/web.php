<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('view:clear');
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('config:cache');
    $exitCode = Artisan::call('optimize:clear');
    $exitCode = Artisan::call('migrate:fresh');
    $exitCode = Artisan::call('db:seed');
    return "what you want";
});

Auth::routes();
Route::get('/register', function () {
    return redirect(\route('login'));
});
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\FrontendController::class, 'index']);
Route::resource('/about', App\Http\Controllers\AboutController::class);
Route::resource('/info', App\Http\Controllers\InfoController::class);
Route::resource('/expertise', App\Http\Controllers\ExpertiesController::class);
Route::resource('/education', App\Http\Controllers\EducationController::class);
Route::resource('/skill', App\Http\Controllers\SkillController::class);
Route::resource('/dev-skill', App\Http\Controllers\DevSkillController::class);
Route::resource('/hero', App\Http\Controllers\HeroController::class);
Route::resource('/features', App\Http\Controllers\FeatureController::class);
Route::resource('/testimonial', App\Http\Controllers\TestimonialController::class);
Route::resource('/static-pricing', App\Http\Controllers\StaticPricingController::class);
Route::resource('/standard-pricing', App\Http\Controllers\StandardPricingController::class);
Route::resource('/premium-pricing', App\Http\Controllers\PremiumPricingController::class);
Route::resource('/message', App\Http\Controllers\MessageController::class);
Route::resource('/portfolio', App\Http\Controllers\PortfolioController::class);
//Route::get('/contact', [App\Http\Controllers\FrontendController::class, 'contact'])->name('contact');
