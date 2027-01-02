<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;
use Framework\Auth\AppUser;

class DbAuthenticator extends SessionAuthenticator
{
    // hash nepoužitého hesla, aby overenie trvalo rovnako dlho aj pri neexistujúcom e-maile
    private const DUMMY_HASH = '$2y$10$2E/blAFII8eT0czXgsQiMewRlwLiXyGoVEJB//Lzt7q0KtNwjQ9G.';

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::getAll('`email` = ?', [$username], limit: 1)[0] ?? null;

        $passwordOk = password_verify($password, $user?->getPasswordHash() ?? self::DUMMY_HASH);
        // Vytvorené s pomocou AI
        if ($user === null || !$passwordOk || $user->getIsBlocked()) {
            return null;
        }

        return new AppIdentity($user->getId(), $user->getName(), $user->getEmail(), $user->getRole());
    }

    /** Po prihlásení vymení ID session (ochrana pred session fixation). */
    public function login(string $username, string $password): bool
    {
        $success = parent::login($username, $password);
        if ($success) {
            session_regenerate_id(true);
        }
        return $success;
    }

    // Vytvorené s pomocou AI
    /** Údaje prihláseného berieme pri každej požiadavke z databázy. */
    public function getUser(): AppUser
    {
        $identity = parent::getUser()->getIdentity();
        $user = $identity instanceof AppIdentity ? User::getOne($identity->getId()) : null;
        if ($user === null || $user->getIsBlocked()) {
            return new AppUser(null);
        }
        return new AppUser(new AppIdentity($user->getId(), $user->getName(), $user->getEmail(), $user->getRole()));
    }
}