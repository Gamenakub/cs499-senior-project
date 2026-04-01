<?php

use App\Http\Controllers\API\SearchSessionController;
use App\Http\Controllers\API\UserArticleCollectionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\API\Auth\AuthenticateController;
use App\Http\Controllers\API\JournalApiController;
use App\Http\Controllers\API\JournalController;
use App\Http\Controllers\API\ArticleController;

Route::as('api.')->group(function () {

    Route::get('/', function () {
        return [
            'version' => '1.0.0',
        ];
    })->name('root');

    Route::post('login', [AuthenticateController::class, 'login'])->name('login');


});


Route::middleware(['auth:sanctum'])->as('api.')->group(function () {
    Route::get('journals', [JournalController::class, 'index'])->name('journals.index');
    Route::get('journals/{journal}', [JournalController::class, 'show'])->name('journals.show');
    Route::get('/me', function (Request $request) {
        return $request->user();
    })->name('me');

    Route::delete('revoke', [AuthenticateController::class, 'revoke'])->name('logout');

    Route::apiResource('journal-apis', JournalApiController::class);

    Route::post(
        'journal-apis/{journalApi}/sync',
        [JournalApiController::class, 'sync']
    )->name('journal-apis.sync');

    Route::patch(
        'journal-apis/{journalApi}/status',
        [JournalApiController::class, 'updateStatus']
    )->name('journal-apis.status');

    Route::get(
        'journal-apis/{journalApi}/articles',
        [ArticleController::class, 'indexBySync']
    )->name('journal-apis.articles');

    Route::get(
        'journal-apis/{journalApi}/articles/{article}',
        [ArticleController::class, 'showBySync']
    )->name('journal-apis.articles.show');

    Route::patch(
        'articles/{article}/status',
        [ArticleController::class, 'updateStatus']
    )->name('articles.status');

    Route::post(
        'journal-apis/{journalApi}/articles/save',
        [ArticleController::class, 'saveImported']
    )->name('articles.save');

    Route::prefix('journals/{journal}/volumes/{volume}')
        ->group(function () {

            Route::get(
                'articles',
                [ArticleController::class, 'indexByVolume']
            )->name('articles.index');

            Route::apiResource('articles', ArticleController::class)
                ->except(['index', 'store']);
        });

    Route::apiResource('articles', ArticleController::class);

    Route::post('/search', [SearchSessionController::class, 'search']);
    Route::get('/search-history', [SearchSessionController::class, 'history']);
    Route::get('/search/{id}', [SearchSessionController::class, 'show']);
    Route::get('/search/{id}/results', [SearchSessionController::class, 'getResults']);
    Route::delete('/search/{id}', [SearchSessionController::class, 'destroy']);

    Route::get('/favorites', [UserArticleCollectionController::class, 'index']);

    Route::post('/favorites/{articleId}', [UserArticleCollectionController::class, 'store']);

    Route::delete('/favorites/{articleId}', [UserArticleCollectionController::class, 'destroy']);

});
