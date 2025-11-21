<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;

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

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contacts', function () {
    $data = [
        'person' => 'Андреев Анатолий Русланович',
        'phone' => '241-321',
        'email' => 'andreev@example.com',
        'note' => 'Свяжитесь по телефону или электронной почте.'
    ];
    return view('contacts', $data);
})->name('contacts');

Route::get('/gallery/{id}', [MainController::class, 'gallery'])->name('gallery');

// Signin routes
Route::get('/signin', [AuthController::class, 'create'])->name('signin.create');
Route::post('/signin', [AuthController::class, 'registration'])->name('signin.register');
