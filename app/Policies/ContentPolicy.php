<?php

namespace App\Policies;

use App\Enums\UserPermission;
use App\Models\Content;
use App\Models\User;

class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(UserPermission::ManageContents->value);
    }

    public function view(User $user, Content $content): bool
    {
        return $this->ownsContent($user, $content);
    }

    public function create(User $user): bool
    {
        return $user->can(UserPermission::ManageContents->value);
    }

    public function update(User $user, Content $content): bool
    {
        return $this->ownsContent($user, $content);
    }

    public function delete(User $user, Content $content): bool
    {
        return $this->ownsContent($user, $content);
    }

    private function ownsContent(User $user, Content $content): bool
    {
        return $user->can(UserPermission::ManageContents->value)
            && $content->user_id === $user->id;
    }
}
