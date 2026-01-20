<?php

use App\Http\Controllers\LlmApiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('article-sync');
}) -> name('article-sync');

Route::resource('llm-apis', LlmApiController::class);

Route::patch(
    'llm-apis/{llmApi}/status',
    [LlmApiController::class, 'updateStatus']
)->name('llm-apis.status');

Route::resource('users', UserController::class);


