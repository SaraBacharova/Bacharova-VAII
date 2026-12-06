<?php

namespace App\Auth;

use Framework\Core\IIdentity;

class AppIdentity implements IIdentity
{
    public function __construct(
        private int $id,
        private string $name,
        private string $email,
        private string $role
    ) {
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
}