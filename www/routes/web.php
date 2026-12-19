<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentsController;

Route::get('/', function () {
    return redirect()->route('contents.index');
});

Route::get('/contents/search', [ContentsController::class, 'search'])->name('contents.search');
Route::resource('contents', ContentsController::class);
