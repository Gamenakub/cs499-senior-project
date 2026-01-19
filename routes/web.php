<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JournalApiController;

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
