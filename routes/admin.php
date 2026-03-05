<?php 

use App\Http\Controllers\AdminDashboard;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleInformationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['adminMiddleware', 'auth'])->prefix('admin')->group(function(){
    
    Route::get('/home', [AdminDashboard::class, 'dashboard'])->name('admin#home');

    // Category CRUD
    Route::group(['prefix' => 'category'], function(){
        Route::get('/list', [CategoryController::class, 'list'])->name('admin#categoryList');   // for Ui
        Route::post('/create', [CategoryController::class, 'create'])->name('admin#categoryList#create');   // to create data in DB
        Route::get('/delete/{id}', [CategoryController::class, 'delete'])->name('admin#categoryList#delete');   // to delete data in DB
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('admin#categoryList#edit');   // to edit data in DB
        Route::post('/update/{id}', [CategoryController::class, 'update'])->name('admin#categoryList#update');   // to update data in DB
    });

    // Product CRUD
    Route::group(['prefix' => 'product'], function(){
        Route::get('{stockList}/list', [ProductController::class, 'list'])->name('admin#productList');   // for Ui
        Route::get('/add', [ProductController::class, 'add'])->name('admin#productList#addProduct');   // for UI
        Route::post('/create',[ProductController::class, 'create'])->name('admin#productList#create');
        Route::get('{stockList}/delete/{id}', [ProductController::class, 'delete'])->name('admin#productList#delete');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('admin#productEdit');    
        Route::post('/update/{id}', [ProductController::class, 'update'])->name('admin#productUpdate');
        Route::get('/detail/{id}', [ProductController::class, 'detail'])->name('admin#productDetail');
    });

    // Payment CRUD
    Route::middleware(['superAdminMiddleware'])->prefix( 'payment')->group( function(){
        Route::get('/list',[PaymentController::class, 'list'])->name('admin#payList');
        Route::post('/create',[PaymentController::class,'create'])->name('admin#payList#create');
        Route::get('/edit/{id}',[PaymentController::class,'edit'])->name('admin#payList#edit');
        Route::post('/update/{id}',[PaymentController::class, 'update'])->name('admin#payList#update');
        Route::get('/delete/{id}',[PaymentController::class, 'delete'])->name('admin#payList#delete');
    });

    // Profile CRUD
    Route::group(['prefix' => 'profile'], function(){
        Route::get('/profile', [AdminProfileController::class, 'detail'])->name('admin#profile');
        Route::get('/edit',[AdminProfileController::class, 'edit'])->name('admin#profile#edit');
        Route::post('/update/{id}',[AdminProfileController::class, 'update'])->name('admin#profile#update');
        Route::get('/changePassword', [AdminProfileController::class, 'changePasswordPage'])->name('admin#profile#changePasswordPage');
        Route::post('/changePass',[AdminProfileController::class,'changePassword'])->name('admin#changePass');
        // Add New Admin
        Route::get('/addAdmin', [AdminProfileController::class, 'add'])->middleware('superAdminMiddleware')->name('admin#addAdmin');
        Route::post('/addAdmin',[AdminProfileController::class, 'createAdmin'])->middleware('superAdminMiddleware')->name('admin#createAdmin');
        Route::get('{accountType}/List',[AdminProfileController::class, 'accountList'])->middleware('superAdminMiddleware')->name('admin#accountList');
        Route::get('{accountType}/delete/{id}',[AdminProfileController::class,'delete'])->middleware('superAdminMiddleware')->name('admin#account#delete');
    });

    // Order Pages 
    Route::group(['prefix' => 'order'], function(){
        Route::get('{orderStatus}/list', [OrderController::class, 'orderList'])->name('admin#orderList');
        Route::get('{orderStatus}/delete/{id}', [OrderController::class, 'deleteOrderList'])->name('admin#orderList#delete');   // to delete data in DB
        Route::get('/order/detail/{order_code}', [OrderController::class, 'orderDetail'])->name('admin#orderDetail');
        Route::get('/reject',[OrderController::class, 'orderReject'])->name('admin#orderReject');
        Route::get('/confirm', [OrderController::class, 'orderConfirm'])->name('admin#orderConfirm');
    });

    // Sale Info Pages 
    Route::group(['prefix' => 'sale'], function(){
        Route::get('/information', [SaleInformationController::class, 'saleInfo'])->name('admin#saleInfo');
    });

    // User Contact
    Route::get('/connectUser',[ContactController::class,'contactUser'])->name('admin#userConnect');
    Route::get('/contactMessage/{id}',[ContactController::class,'message'])->name('admin#userMessage');
    Route::get('/deleteMessage/{id}',[ContactController::class,'delete'])->name('admin#userDelete');


});