<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LlmApiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\JournalApiController;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return redirect()->route("login");
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('journal-apis', JournalApiController::class);
    Route::post(
        'journal-apis/{journalApi}/sync',
        [JournalApiController::class, 'sync']
    )->name('journal-apis.sync');

    Route::patch(
        'journal-apis/{journalApi}/updateStatus',
        [JournalApiController::class, 'updateStatus']
    )->name('journal-apis.updateStatus');

    Route::get(
        '/journal-apis/{journalApi}/articles',
        [ArticleController::class, 'indexBySync']
    )->name('journal-apis.articles');

    Route::get(
        '/journal-apis/{journalApi}/articles/{article}',
        [ArticleController::class, 'showBySync']
    )->name('journal-apis.articles.show');

    Route::patch(
        '/articles/{article}/updateStatus',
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

    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::resource('users', UserController::class);
});



require __DIR__.'/auth.php';
