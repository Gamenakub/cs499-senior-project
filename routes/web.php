<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LlmApiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JournalApiController;
use App\Http\Controllers\ArticleController;

Route::resource('journal-apis', JournalApiController::class);
Route::post(
    'journal-apis/{journalApi}/sync',
    [JournalApiController::class, 'sync']
)->name('journal-apis.sync');

Route::patch(
    'journal-apis/{journalApi}/updateStatus',
    [JournalApiController::class, 'updateStatus']
)->name('journal-apis.updateStatus');

Route::post(
    'journal-apis/{journalApi}/sync',
    [JournalApiController::class, 'sync']
)->name('journal-apis.sync');

Route::get(
    '/journal-apis/{journalApi}/articles',
    [ArticleController::class, 'showImported']
)->name('journal-apis.articles');

Route::patch(
    '/articles/{article}/status',
    [ArticleController::class, 'updateStatus']
)->name('articles.updateStatus');

Route::patch(
    '/journal-apis/{journalApi}/articles/save',
    [ArticleController::class, 'saveImported']
)->name('articles.saveAll');

Route::resource('llm-apis', LlmApiController::class);

Route::patch(
    'llm-apis/{llmApi}/status',
    [LlmApiController::class, 'updateStatus']
)->name('llm-apis.status');

Route::resource('users', UserController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
