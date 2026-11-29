<?php

namespace App\Policies;

use App\Models\Automation;
use App\Models\User;

class AutomationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Automation $automation): bool
    {
        return $this->hasAccess($user, $automation);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Automation $automation): bool
    {
        return $this->isManager($user, $automation);
    }

    public function toggle(User $user, Automation $automation): bool
    {
        return $this->isManager($user, $automation);
    }

    public function delete(User $user, Automation $automation): bool
    {
        return $this->isManager($user, $automation);
    }

    private function hasAccess(User $user, Automation $automation): bool
    {
        if ($automation->instagram_account_id === null) {
            return true;
        }

        return $automation->instagramAccount
            ->users()
            ->where('users.id', $user->id)
            ->exists();
    }

    private function isManager(User $user, Automation $automation): bool
    {
        $account = $automation->instagramAccount;

        if (!$account) {
            return true;
        }

        if ($account->owner_user_id === $user->id) {
            return true;
        }

        return $account->users()
            ->where('users.id', $user->id)
            ->wherePivotIn('role', ['owner', 'manager'])
            ->exists();
    }
}
