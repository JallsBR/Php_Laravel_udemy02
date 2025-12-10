<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Middleware\CheckIsLogged;
use App\Http\Middleware\CheckIsNotLogged;


// Auth

// rotas públicas - middleware checkIsNotLogged
Route::middleware([CheckIsNotLogged::class])->group(function () {

    Route::get('/login', [AuthController::class, 'login']);
    Route::post('/loginSubmit', [AuthController::class, 'loginSubmit']);

});

// rotas protegidas - middleware checkIsLogged
Route::middleware([CheckIsLogged::class])->group(function () {

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [MainController::class, 'index'])->name('home');
    Route::get('/newNote', [MainController::class, 'newNote'])->name('new');
    Route::post('/newNoteSubmit', [MainController::class, 'newNoteSubmit'])->name('newNoteSubmit');

    Route::get('/edit/{id}', [MainController::class, 'editNote'])->name('edit');
    Route::post('/editSubmit', [MainController::class, 'editNoteSubmit'])->name('editNoteSubmit');
    Route::get('/delete/{id}', [MainController::class, 'deleteNote'])->name('delete');
    Route::get('deleteNoteConfirm/{id}', [MainController::class, 'deleteNoteConfirm'])->name('deleteConfirm');

});



