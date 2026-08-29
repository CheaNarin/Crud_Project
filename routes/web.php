<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Route::get('/layout/app',function(){
//     return view('layout.app');
// });


Route::middleware('guest')->group(function(){
Route::get('/register',[AuthController::class,'registerForm'])->name('auth.register');
Route::post('/auth/register',[AuthController::class,'register'])->name('register');
Route::get('/login',[AuthController::class,'loginForm'])->name('loginForm');
Route::post('/login',[AuthController::class,'login'])->name('auth.login');
});

Route::middleware('auth')->group(function(){
   

    Route::post('/logout',[AuthController::class,'logout'])->name('auth.logout');

    // Route::get('/categories/index',[CategoriesController::class,'index'])->name('categories.index');
    // Route::get('/categories/create',[CategoriesController::class,'create'])->name('categories.create');
    // Route::post('/categories/store',[CategoriesController::class,'store'])->name('categories.store');
    // Route::get('/categories/edit/{id}',[CategoriesController::class,'edit'])->name('categories.edit');
    // Route::put('/categories/update/{id}',[CategoriesController::class,'update'])->name('categories.update');
    // Route::delete('/categories/destroy/{id}',[CategoriesController::class,'destroy'])->name('categories.destroy');

    // Route::get('/product/index',[ProductController::class,'index'])->name('product.index');
    // Route::get('/product/create',[ProductController::class,'create'])->name('product.create');
    // Route::post('/product/store',[ProductController::class,'store'])->name('product.store');
    // Route::delete('/product/destroy/{id}',[ProductController::class, 'destroy'])->name('product.destroy');
    // Route::put('/product/update/{id}',[ProductController::class,'update'])->name('product.update');
    // Route::get('/product/edit/{id}',[ProductController::class,'edit'])->name('product.edit');
});
Route::middleware(['auth','role:admin'])->group(function(){

    Route::get('/dashboard', function(){
        return view('dashboard');
    })->name('dashboard');

    
    Route::get('/categories/index',[CategoriesController::class,'index'])->name('categories.index');
    Route::get('/categories/create',[CategoriesController::class,'create'])->name('categories.create');
    Route::post('/categories/store',[CategoriesController::class,'store'])->name('categories.store');
    Route::get('/categories/edit/{id}',[CategoriesController::class,'edit'])->name('categories.edit');
    Route::put('/categories/update/{id}',[CategoriesController::class,'update'])->name('categories.update');
    Route::delete('/categories/destroy/{id}',[CategoriesController::class,'destroy'])->name('categories.destroy');

    Route::get('/product/index',[ProductController::class,'index'])->name('product.index');
    Route::get('/product/create',[ProductController::class,'create'])->name('product.create');
    Route::post('/product/store',[ProductController::class,'store'])->name('product.store');
    Route::delete('/product/destroy/{id}',[ProductController::class, 'destroy'])->name('product.destroy');
    Route::put('/product/update/{id}',[ProductController::class,'update'])->name('product.update');
    Route::get('/product/edit/{id}',[ProductController::class,'edit'])->name('product.edit');
})
;

