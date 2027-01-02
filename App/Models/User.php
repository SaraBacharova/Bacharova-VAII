<?php

// Vytvorené s pomocou AI

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?array $fillable = [];

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?string $email = null;
    protected ?string $passwordHash = null;
    protected ?string $role = null;
    protected ?string $avatarPath = null;
    protected ?string $createdAt = null;
    protected ?int $isBlocked = 0;

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function getPasswordHash(): ?string { return $this->passwordHash; }
    public function setPasswordHash(string $passwordHash): void { $this->passwordHash = $passwordHash; }
    public function getRole(): ?string { return $this->role; }
    public function setRole(string $role): void { $this->role = $role; }
    public function getAvatarPath(): ?string { return $this->avatarPath; }
    public function setAvatarPath(?string $avatarPath): void { $this->avatarPath = $avatarPath; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function setCreatedAt(string $createdAt): void { $this->createdAt = $createdAt; }
    public function getIsBlocked(): bool { return (bool)$this->isBlocked; }
    public function setIsBlocked(bool $isBlocked): void { $this->isBlocked = (int)$isBlocked; }
}