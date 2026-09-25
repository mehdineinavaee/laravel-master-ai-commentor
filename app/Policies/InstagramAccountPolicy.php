<?php

namespace App\Policies;

use App\Models\InstagramAccount;
use App\Models\User;

class InstagramAccountPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(
        User $user,
        InstagramAccount $account
    ): bool {
        return $this->hasAccess($user, $account);
    }

    public function disconnect(
        User $user,
        InstagramAccount $account
    ): bool {
        if ($account->owner_user_id === $user->id) {
            return true;
        }

        return $account->users()
            ->where('users.id', $user->id)
            ->wherePivotIn('role', ['owner', 'manager'])
            ->exists();
    }

    public function update(
        User $user,
        InstagramAccount $account
    ): bool {
        if ($account->owner_user_id === $user->id) {
            return true;
        }

        return $account->users()
            ->where('users.id', $user->id)
            ->wherePivotIn('role', ['owner', 'manager'])
            ->exists();
    }

    private function hasAccess(
        User $user,
        InstagramAccount $account
    ): bool {
        if ($account->owner_user_id === $user->id) {
            return true;
        }

        return $account->users()
            ->where('users.id', $user->id)
            ->exists();
    }
}
