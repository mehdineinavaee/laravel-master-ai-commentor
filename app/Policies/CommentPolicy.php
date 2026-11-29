<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function reply(User $user, Comment $comment): bool
    {
        return $this->isManager($user, $comment);
    }

    public function updateStatus(User $user, Comment $comment): bool
    {
        return $this->isManager($user, $comment);
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $this->isManager($user, $comment);
    }

    private function isManager(User $user, Comment $comment): bool
    {
        $account = $comment->instagramAccount;

        if ($account->owner_user_id === $user->id) {
            return true;
        }

        return $account->users()
            ->where('users.id', $user->id)
            ->wherePivotIn('role', ['owner', 'manager'])
            ->exists();
    }
}
