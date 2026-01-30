<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ContactusController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AddproductController;
use App\Http\Controllers\ViewproductController;
use App\Http\Controllers\UpdateproductController;
use App\Http\Controllers\DeleteController;
use App\Http\Controllers\ViewcustomerController;
use App\Http\Controllers\DeletecustomerController;
use App\Http\Controllers\ViewcartController;


Route::get('/index', [IndexController::class, 'index']);
Route::get('/index', [IndexController::class, 'showproducts'])->name('showproducts');

Route::get('/shop', [ShopController::class, 'index']);  

Route::get('/review', [ReviewController::class, 'review']);  

Route::get('/cart', [CartController::class, 'cart']);  
Route::post('/cart', [CartController::class, 'register'])->name('registercart');
Route::post('/cartlog', [CartController::class, 'loginform'])->name('loginregister');

Route::post('/add-to-cart', [ViewcartController::class, 'addToCart'])->name('add.to.cart');
Route::get('/viewcart', [ViewcartController::class, 'cart'])->name('cartview');
Route::post('/cart/remove', [ViewcartController::class, 'removeItem'])->name('cart.remove');
Route::post('/update', [ViewcartController::class, 'update'])->name('cart.update');



Route::get('/contactus', [ContactusController::class, 'contact']);  
 Route::post('/contactus', [ContactusController::class, 'contactus'])->name('contactus');  

 Route::get('/dashlogin' , [DashboardController::class,'login']);
 Route::post('/dashlogin' , [DashboardController::class,'submitform'])->name('login');

Route::get('/dashboard' , [DashboardController::class,'dashboard'])->name('dashboard');;

Route::get('/addproduct' , [AddproductController::class,'addproduct']);
Route::post('/addproduct' , [AddproductController::class,'add'])->name('addproduct');

// Route::get('/viewproduct' , [ViewproductController::class,'viewproduct']);
Route::get('/viewproduct', [ViewproductController::class, 'showProducts'])->name('showProducts');

Route::get('/updateproduct/{id}', [UpdateproductController::class, 'edit']) ->name('updateproduct');
// UPDATE PRODUCT (POST)
Route::post('/updateproduct/{id}', [UpdateproductController::class, 'update'])->name('updateproduct.save');


Route::delete('/deleteproduct/{id}', [DeleteController::class, 'destroy'])->name('deleteproduct');

Route::get('/viewcustomer', [ViewcustomerController::class, 'viewcontact'])->name('viewcontact');

Route::get('/deletecustomer/{id}', [DeletecustomerController::class, 'delete'])->name('deletecontact');