<?php

use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/user'], function(){
    Route::get('',[UserController::class, 'index'])->name('user');
    Route::get('/{user}',[UserController::class, 'show'])->name('user.show');
    Route::post('',[UserController::class, 'store'])->name('user.store');
    Route::patch('/{user}',[UserController::class, 'update'])->name('user.update');
    Route::delete('/{user}',[UserController::class, 'destroy'])->name('user.destroy');

    Route::patch('/founds/add/{user}', [UserController::class, 'addFounds'])->name('user.add-founds');
    Route::patch('/founds/remove/{user}', [UserController::class, 'removeFounds'])->name('user.remove-founds');
});

Route::group(['prefix' => '/transaction'], function(){
    Route::get('',[TransactionController::class, 'index'])->name('transaction');
    Route::get('/{id}',[TransactionController::class, 'show'])->name('transaction.show');
    Route::post('',[TransactionController::class, 'store'])->name('transaction.store');
    Route::patch('/{id}',[TransactionController::class, 'update'])->name('transaction.update');
    Route::delete('/{id}',[TransactionController::class, 'destroy'])->name('transaction.destroy');
});