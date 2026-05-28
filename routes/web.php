<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentinfoController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('student_info', StudentinfoController::class);