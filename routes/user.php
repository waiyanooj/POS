<?php

use App\Http\Controllers\ActionLogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware('userMiddleware')->prefix('user')->group(function(){
    Route::get('/home', [UserController::class, 'home'])->name('user#home');
    Route::get('/list',[UserController::class,'list'])->name('user#productList');
    Route::get('/detail/{id}',[UserController::class,'detail'])->name('user#productDetail');

    // Cart
    Route::post('/addCart',[UserController::class,'addCart'])->name('user#addToCart');
    Route::group(['prefix' => 'cart'], function(){
        Route::get('/list',[CartController::class,'list'])->name('user#cartList');
        Route::get('/deleteCart',[CartController::class,'deleteCart'])->name('user#deleteCart');
        Route::get('/orderList', [CartController::class, 'orderList'])->name('user#orderList');
        Route::get('/deleteOrder/{id}', [CartController::class, 'deleteOrder'])->name('user#deleteOrder');
    });

    // Comment
    Route::post('/comment',[UserController::class, 'comment'])->name('user#product#comment');
    Route::get('/delete/{id}',[UserController::class,'delete'])->name('user#deleteComment');

    // Rating
     Route::post('/rating',[UserController::class,'rating'])->name('user#rating');

    // Profile
    Route::group(['prefix' => 'profile'], function(){
        Route::get('/profile',[UserProfileController::class,'profile'])->name('user#profilePage');
        Route::get('/edit',[UserProfileController::class,'edit'])->name('user#editPage');
        Route::post('/update/{id}', [UserProfileController::class, 'update'])->name('user#profileUpdate');
        Route::get('/changePass',[UserProfileController::class, 'changePassword'])->name('user#changePassword');
        Route::post('/passwordUpdate',[UserProfileController::class, 'passwordUpdate'])->name('user#passwordUpdate');
    });


    // Payment 
    Route::get('/payment',[OrderController::class,'paymentPage'])->name('user#paymentPage');
    Route::post('/payment',[OrderController::class,'payment'])->name('user#payment');
    Route::get('/cartTemp', [OrderController::class, 'cartTemp'])->name('user#cartTemp');

    // Contact
        Route::post('/user/contact', [UserController::class, 'userContact'])->name('user#contact#user');

    // Action
        Route::post('/action',[ActionLogController::class,'action'])->name('user#action');
    
});