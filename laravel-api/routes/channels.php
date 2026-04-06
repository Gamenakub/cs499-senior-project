<?php

use App\Models\SearchSession;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('journal-sync.{id}', function ($user) {
    return $user->isAdmin();
}, ['guards' => ['sanctum']]);

Broadcast::channel('search.{id}', function ($user, $id) {
    return $user->id === SearchSession::find($id)?->user_id;
}, ['guards' => ['sanctum']]);
