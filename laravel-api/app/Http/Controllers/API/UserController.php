<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()->latest()->get();

        return response()->json([
            'data' => $users
        ]);
    }

    public function show(User $user)
    {
        return response()->json([
            'data' => $user
        ]);
    }

    public function toggleBan(Request $request, User $user)
    {
        if ($request->user()->role !== UserRole::ADMIN) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'You cannot change your own status'], 400);
        }

        $newStatus = $user->status === UserStatus::BANNED
            ? UserStatus::ACTIVE
            : UserStatus::BANNED;

        $user->update([
            'status' => $newStatus,
        ]);

        return response()->json([
            'message' => 'User status updated',
            'status' => $user->status->value,
            'data' => $user
        ]);
    }
}
