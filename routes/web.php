<?php

use Illuminate\Support\Facades\Route;
use App\http\controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('student', StudentController::class);