<?php

namespace App\Policies;

use App\Enums\JournalApi\JournalApiStatus;
use App\Enums\JournalApi\JournalApiSyncStatus;
use App\Models\JournalApi;
use App\Models\User;

class JournalApiPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, JournalApi $journalApi): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, JournalApi $journalApi): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, JournalApi $journalApi): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, JournalApi $journalApi): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, JournalApi $journalApi): bool
    {
        return false;
    }

    public function sync(User $user, JournalApi $journalApi): bool
    {
        return $user->isAdmin()
            && $journalApi->status === JournalApiStatus::ACTIVE
            && $journalApi->sync_status === JournalApiSyncStatus::IDLE;
    }
}
