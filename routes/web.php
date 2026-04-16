<?php
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class,'home'])->name('users.home');

Route::get('/users/{user}/edit',[UserController::class,'edit'])->name('users.edit');

Route::get('/users/create',[UserController::class,'create'])->name('users.create');

Route::post('/users/add',[UserController::class,'add'])->name('users.add');

Route::put('/users/{user}',[UserController::class,'update'])->name('users.update');

Route::delete('/users/{user}',[UserController::class, 'delete'])->name('users.delete');

