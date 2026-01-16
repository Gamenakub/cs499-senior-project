<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleSyncController;

Route::resource('article-sync', ArticleSyncController::class) -> names('article-sync');
