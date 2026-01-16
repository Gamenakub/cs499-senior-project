<?php

use App\Http\Controllers\LlmApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('article-sync');
}) -> name('article-sync');

Route::resource('llm-apis', LlmApiController::class)
    ->except(['create', 'edit', 'show']);

Route::patch(
    'llm-apis/{llmApi}/toggle',
    [LlmApiController::class, 'toggle']
)->name('llm-apis.toggle');


