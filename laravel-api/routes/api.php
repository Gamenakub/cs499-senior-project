<?php

use App\Http\Controllers\API\EmailVerificationController;
use App\Http\Controllers\API\SearchSessionController;
use App\Http\Controllers\API\UserArticleCollectionController;
use App\Http\Controllers\API\UserController;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\API\Auth\AuthenticateController;
use App\Http\Controllers\API\JournalApiController;
use App\Http\Controllers\API\JournalController;
use App\Http\Controllers\API\ArticleController;
use Illuminate\Support\Facades\URL;

Route::as('api.')->group(function () {

    Route::get('/', function () {
        return [
            'version' => '1.0.0',
        ];
    })->name('root');

    Route::post('login', [AuthenticateController::class, 'login'])->name('login');
    Route::post('/register', [AuthenticateController::class, 'register']);
});


Route::middleware(['auth:sanctum', 'verified'])->as('api.')->group(function () {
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
        'articles/{article}/toggle',
        [ArticleController::class, 'toggle']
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

    Route::prefix('journals/{journal}/issues/{issue}')
        ->group(function () {

            Route::get(
                'articles',
                [ArticleController::class, 'indexByIssue']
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

    Route::post('/favorites/{articleId}', [UserArticleCollectionController::class, 'store']);

    Route::delete('/favorites/{articleId}', [UserArticleCollectionController::class, 'destroy']);

    Route::get('/my-favorites', [UserArticleCollectionController::class, 'index']);

    Route::get(
        '/articles/{articleId}/is-favorite',
        [UserArticleCollectionController::class, 'isFavorite']
    );

    Route::post(
        '/articles/is-favorite',
        [UserArticleCollectionController::class, 'checkFavorites']
    );
    Route::get('journal-apis/{id}/progress', [JournalApiController::class, 'progress']);
    Route::delete('revoke', [AuthenticateController::class, 'revoke'])->name('user.revoke');

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show']);

    Route::patch('/users/{user}/toggle-ban', [UserController::class, 'toggleBan']);

    Route::get('/search/{id}/progress', [SearchSessionController::class, 'progress']);
});

Broadcast::routes(['middleware' => ['auth:sanctum']]);

Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1');
});
