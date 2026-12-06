<?php

namespace App\Auth;

use Framework\Auth\AppUser;

final class Role
{
    public const READER = 'reader';
    public const MODERATOR = 'moderator';
    public const ADMIN = 'admin';

    private const LEVELS = [
        self::READER => 1,
        self::MODERATOR => 2,
        self::ADMIN => 3,
    ];

    /** Má prihlásený používateľ aspoň rolu $required? Neprihlásený nemá žiadnu. */
    public static function atLeast(AppUser $user, string $required): bool
    {
        $identity = $user->getIdentity();
        if (!$identity instanceof AppIdentity) {
            return false;
        }
        $level = self::LEVELS[$identity->getRole()] ?? 0;
        return $level >= (self::LEVELS[$required] ?? PHP_INT_MAX);
    }
}