<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentsController;
use App\Http\Controllers\IconsController;
use App\Http\Controllers\MetaManagerController;
use App\Http\Controllers\TermsController;

Route::get('/', function () {
    return redirect()->route('contents.index');
});

Route::get('/contents/search', [ContentsController::class, 'search'])->name('contents.search');
Route::resource('contents', ContentsController::class);
Route::get('/icons', [IconsController::class, 'index'])->name('icons.index');
Route::post('/icons', [IconsController::class, 'store'])->name('icons.store');
Route::delete('/icons/{id}', [IconsController::class, 'destroy'])->name('icons.destroy');
Route::get('/meta-manager', [MetaManagerController::class, 'index'])->name('meta-manager.index');
Route::post('/meta-manager/toggle-relation', [MetaManagerController::class, 'toggleRelation'])->name('meta-manager.toggle-relation');
Route::post('/meta-manager/toggle-prominent', [MetaManagerController::class, 'toggleProminent'])->name('meta-manager.toggle-prominent');
Route::post('/meta-manager/toggle-render-icon', [MetaManagerController::class, 'toggleRenderIcon'])->name('meta-manager.toggle-render-icon');
Route::get('/terms', [TermsController::class, 'index'])->name('terms.index');
Route::post('/terms', [TermsController::class, 'store'])->name('terms.store');
Route::delete('/terms/{id}', [TermsController::class, 'destroy'])->name('terms.destroy');
