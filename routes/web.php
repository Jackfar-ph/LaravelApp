<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [App\Http\Controllers\HomeController::class, 'home']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');

Auth::routes();

use App\Http\Controllers\UserController;

Route::get('/add', [UserController::class, 'index'])->name('add');
Route::post('/add_user', [UserController::class, 'store'])->name('add_user');
Route::get('/edit_user/{id}', [UserController::class, 'edit'])->name('edit_user');
Route::post('/update_user/{id}', [UserController::class, 'update'])->name('update_user');
Route::post('/destroy_user/{id}', [UserController::class, 'destroy'])->name('destroy_user');
Route::get('/subjects', [App\Http\Controllers\HomeController::class, 'subjects'])->name('subjects');
Route::get('user_subjects/{id}',    [UserController::class, 'user_subjects'])->name('user_subjects');
Route::get('add_user_subject/{id}', [UserController::class, 'add_user_subject'])->name('add_user_subject');
Route::get('/create_subject', [UserController::class, 'create_subject'])->name('create_subject');
Route::post('/store_subject', [UserController::class, 'store_subject'])->name('store_subject');
Route::get('/edit_subject/{id}', [UserController::class, 'edit_subject'])->name('edit_subject');
Route::post('/update_subject/{id}', [UserController::class, 'update_subject'])->name('update_subject');
Route::post('/destroy_subject/{id}', [UserController::class, 'destroy_subject'])->name('destroy_subject');
Route::post('/assign_subject', [UserController::class, 'assign_subject'])->name('assign_subject');