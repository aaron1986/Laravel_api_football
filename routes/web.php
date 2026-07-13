<?php
use App\Http\Controllers\apiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/football', [apiController::class, 'footballAPi']);