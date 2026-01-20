<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', User::class);
        $users = User::orderByRaw(
            "CASE WHEN role = ? THEN 0 ELSE 1 END",
            [UserRole::ADMIN->value]
        )
            ->orderBy('updated_at', 'desc')
            ->paginate(6);

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        Gate::authorize('view', User::class);
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        Gate::authorize('update', User::class);
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        Gate::authorize('update', User::class);
        $validated = $request->validate([
            'status' => ['required', 'in:active,banned'],
        ]);

        if ($user->id === auth()->id()
            && $validated['status'] === UserStatus::BANNED->value) {

            return redirect()
                ->route('users.show', $user)
                ->with('error', 'You cannot ban your own account.');
        }

        if ($user->role === UserRole::ADMIN
            && $validated['status'] === UserStatus::BANNED->value) {

            return redirect()
                ->route('users.show', $user)
                ->with('error', 'Administrator account cannot be banned.');
        }

        $user->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'User status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete', User::class);
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('users.show', $user)
                ->with('error', 'You cannot delete your own account.');
        }

        if ($user->role === UserRole::ADMIN) {
            return redirect()
                ->route('users.show', $user)
                ->with('error', 'Admin user cannot be deleted.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
