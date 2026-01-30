<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\SendEmailController;

Route::get('/', function () {
    return view('welcome');
});

// route::get('send/mail', [SendEmailController::class, 'sendEmailResponse']);
