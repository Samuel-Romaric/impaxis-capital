<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Dashboard\Actuality\ActualityController;
use App\Http\Controllers\Dashboard\Actuality\CategoryController;
use App\Http\Controllers\Dashboard\ManagerController;
use App\Http\Controllers\Dashboard\Users\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/dashboard', [ManagerController::class, 'index'])->name('dashboard');

// Route of Post for actuality
Route::get('/actualities', [ManagerController::class, 'actualityAll'])->name('actualities.all');
Route::get('/actuality/create', [ActualityController::class, 'actualityCreate'])->name('actuality.create');
Route::post('/actuality/store', [ActualityController::class, 'actualityStore'])->name('actuality.store');
Route::get('/actuality/{item_id}/edit', [ActualityController::class, 'actualityEdit'])->name('actuality.edit');
Route::post('/actuality/update', [ActualityController::class, 'actualityUpdate'])->name('actuality.update');
Route::delete('/actuality/delete', [ActualityController::class, 'actualityDelete'])->name('actuality.delete');

// Route of Categories for actuality
Route::get('/actu/categories', [ManagerController::class, 'categoryAll'])->name('categories.all');
Route::get('/actu/categories/create', [CategoryController::class, 'categoryCreate'])->name('category.create');
Route::post('/actu/categories/store', [CategoryController::class, 'categoryStore'])->name('category.store');
Route::get('/actu/category/{item_id}/{slug}/edit/', [CategoryController::class, 'categoryEdit'])->name('category.edit');
Route::post('/actu/category/update', [CategoryController::class, 'categoryUpdate'])->name('category.update');
Route::delete('/actu/category/delete', [CategoryController::class, 'categoryDelete'])->name('category.delete');

// Route of users 
// Route::group(['prefix' => 'users', 'as' => 'users.'], function () {
//     Route::get('/', [ManagerController::class, 'usersAll'])->name('all');
//     Route::get('/create', [UserController::class, 'usersCreate'])->name('create');
//     Route::post('/store', [UserController::class, 'usersStore'])->name('store');
//     Route::get('/{item_id}/blocked', [UserController::class, 'userBlocked'])->name('blocked');
//     Route::get('/{item_id}/reset-password', [UserController::class, 'userResetPassword'])->name('reset-password');

//     // Route of user setting
//     Route::get('/{item_id}/edit', [UserController::class, 'userEdit'])->name('edit');
//     Route::post('/update', [UserController::class, 'userUpdate'])->name('update');
// });
Route::get('/users', [ManagerController::class, 'usersAll'])->name('users.all');
Route::get('/users/create', [UserController::class, 'usersCreate'])->name('users.create');
Route::post('/users/store', [UserController::class, 'userStore'])->name('users.store');
Route::get('/user/{item_id}/blocked', [UserController::class, 'userBlocked'])->name('users.blocked');
Route::get('/user/{item_id}/reset-password', [UserController::class, 'userResetPassword'])->name('users.reset-password');
Route::get('/user/{item_id}/add-privilege', [UserController::class, 'userAddPrivilege'])->name('users.add-privilege');
Route::delete('/user/delete', [UserController::class, 'userDelete'])->name('users.delete');

// Route of user setting
Route::get('/users/profile/', [UserController::class, 'userProfile'])->name('users.profile');
Route::get('/users/settings/', [UserController::class, 'userSetting'])->name('users.setting');
Route::post('/users/settings/update', [UserController::class, 'userUpdate'])->name('users.profile.update');
Route::post('/users/settings/password/update', [UserController::class, 'userPasswordUpdate'])->name('users.profile.password.update');

// Route of authentication
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');