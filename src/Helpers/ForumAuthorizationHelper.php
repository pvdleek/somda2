<?php

namespace App\Helpers;

use App\Entity\ForumForum;
use App\Entity\User;
use App\Generics\RoleGenerics;

final class ForumAuthorizationHelper
{
    public function mayView(ForumForum $forum, ?User $user = null): bool
    {
        if ($forum->type === ForumForum::TYPE_PUBLIC || (null !== $user) && $user->hasRole(RoleGenerics::ROLE_ADMIN)) {
            return true;
        }
        if (\in_array($forum->type, [ForumForum::TYPE_LOGGED_IN, ForumForum::TYPE_ARCHIVE], true)) {
            return null !== $user;
        }
        return \in_array($user, $forum->getModerators(), true);
    }

    public function mayPost(ForumForum $forum, ?User $user = null): bool
    {
        if (!$this->mayView($forum, $user) || $forum->type === ForumForum::TYPE_ARCHIVE) {
            return false;
        }
        if (null !== $user && !$user->active) {
            return false;
        }
        if (\in_array($forum->type, [ForumForum::TYPE_PUBLIC, ForumForum::TYPE_LOGGED_IN], true)) {
            return null !== $user;
        }
        return $this->userIsModerator($forum, $user);
    }

    public function userIsModerator(ForumForum $forum, ?User $user = null): bool
    {
        return null !== $user
            && (\in_array($user, $forum->getModerators(), true) || $user->hasRole(RoleGenerics::ROLE_ADMIN));
    }
}
