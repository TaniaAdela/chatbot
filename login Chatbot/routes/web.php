<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SesiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

route::middleware(['guest'])->group(function(){
    Route::get('/',[SesiController::class,'index'])->name('login');
    Route::post('/',[SesiController::class,'login']); 
});
route::get('/home',function(){
    return redirect('/admin');
});

route::middleware(['auth'])->group(function(){
    Route::get('/admin',[AdminController::class, 'index']);
    Route::get('/admin/operator',[AdminController::class, 'operator'])->middleware('userAkses:operator');
    Route::get('/admin/mahasiswa',[AdminController::class, 'mahasiswa'])->middleware('userAkses:mahasiswa');
    Route::get('/admin/dosen',[AdminController::class, 'dosen'])->middleware('userAkses:dosen');
    route::get('/logout',[SesiController::class, 'logout']);    
});

