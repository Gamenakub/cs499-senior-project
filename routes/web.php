<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JournalApiController;

Route::resource('journal-api', JournalApiController::class)
    ->names('journal-api');
