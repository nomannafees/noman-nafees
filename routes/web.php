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

//Route::get('/', function () {
//    return view('frontend.index');
//});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\FrontendController::class, 'index']);
Route::resource('/about', App\Http\Controllers\AboutController::class);
Route::resource('/info', App\Http\Controllers\InfoController::class);
Route::resource('/expertise', App\Http\Controllers\ExpertiesController::class);
Route::resource('/education', App\Http\Controllers\EducationController::class);
Route::resource('/skill', App\Http\Controllers\SkillController::class);
