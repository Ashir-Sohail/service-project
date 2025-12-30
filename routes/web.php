<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    echo "Route executed";
    return 'Hello, browser!';
});
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index']);
