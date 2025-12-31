<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeatherController;
use App\Http\Middleware\IsUserExist;
use App\Http\Controllers\ApiController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/token', function () {
    return csrf_token();
});

Route::group([
    'prefix' => 'api/{lang}',
    'middleware' => 'setLocale'
], function () {

    # Product
    Route::post('/createProduct', [ProductController::class,'createProduct'])->middleware('auth:sanctum');
    Route::get('/getProductById', [ProductController::class, 'getProductById']);
    //Route::post('/store', [ProductController::class, 'store']); // create

    # Category
    Route::get('/getCategoryWithProduct/{id}', [CategoryController::class, 'getCategoryWithProduct']);

    # User 
    Route::post('/register', [UserController::class, 'register']);
    Route::post('/login', [UserController::class, 'login']);
    Route::get('/getUsers', [UserController::class, 'getUsers'])->middleware('auth:sanctum');
    Route::get('/getProfile', [UserController::class, 'getProfile'])->middleware('auth:sanctum');
    Route::post('/editProfile', [UserController::class, 'editProfile'])->middleware('auth:sanctum');
    Route::delete('/deleteUser/{id}',[UserController::class,'deleteUser'])->middleware('auth:sanctum');
    Route::put('/changePassword', [UserController::class, 'changePassword'])->middleware('auth:sanctum');
    Route::post('/logout', [UserController::class, 'logout']);

    Route::post('/verifyOtp', [UserController::class, 'verifyOtp']);
    Route::post('/sendResetLinkToResetPassword', [UserController::class, 'sendResetLinkToResetPassword']);
    Route::get('/weather/{city}', [WeatherController::class, 'show']);
});



Route::get('/api/csrf-token', [ProductController::class, 'getCsrfToken']);


 