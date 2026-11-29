<?php

namespace App\Policies;

use App\Models\AutomationRule;
use App\Models\User;

class AutomationRulePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, AutomationRule $rule): bool
    {
        return $this->isManager($user, $rule);
    }

    public function toggle(User $user, AutomationRule $rule): bool
    {
        return $this->isManager($user, $rule);
    }

    public function delete(User $user, AutomationRule $rule): bool
    {
        return $this->isManager($user, $rule);
    }

    private function isManager(User $user, AutomationRule $rule): bool
    {
        $account = $rule->instagramAccount;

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
