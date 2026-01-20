<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\JournalApiController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\LlmApiController;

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

Route::resource('journals', JournalController::class);

Route::prefix('journals/{journal}/volumes/{volume}')
    ->group(function () {

        Route::get(
            'articles',
            [ArticleController::class, 'indexByVolume']
        )->name('articles.index');

        Route::resource('articles', ArticleController::class)
            ->except(['index', 'create', 'store']);
    });

Route::resource('llm-apis', LlmApiController::class);

Route::patch(
    'llm-apis/{llmApi}/status',
    [LlmApiController::class, 'updateStatus']
)->name('llm-apis.status');

Route::resource('users', UserController::class);
