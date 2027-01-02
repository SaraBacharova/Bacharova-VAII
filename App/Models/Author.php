<?php

// Vytvorené s pomocou AI

namespace App\Models;

use Framework\Core\Model;

/**
 * Model autora knihy (tabuľka `authors`).
 */
class Author extends Model
{
    protected static ?array $fillable = ['name', 'bio'];

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?string $bio = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(?string $bio): void
    {
        $this->bio = $bio;
    }
}