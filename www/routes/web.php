<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentsController;
use App\Http\Controllers\IconsController;

Route::get('/', function () {
    return redirect()->route('contents.index');
});

Route::get('/contents/search', [ContentsController::class, 'search'])->name('contents.search');
Route::resource('contents', ContentsController::class);
Route::get('/icons', [IconsController::class, 'index'])->name('icons.index');
Route::post('/icons', [IconsController::class, 'store'])->name('icons.store');
Route::delete('/icons/{id}', [IconsController::class, 'destroy'])->name('icons.destroy');
