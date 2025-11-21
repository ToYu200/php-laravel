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

Route::get('/', function () {
    return view('home');
})->name('home');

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
