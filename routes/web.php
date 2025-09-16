<?php
use App\Http\Controllers\EskulController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/',[EskulController::class, 'index']);