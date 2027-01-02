<?php

// Vytvorené s pomocou AI

namespace App\Models;

use Framework\Core\Model;

/**
 * Model žánru knihy (tabuľka `genres`).
 */
class Genre extends Model
{
    protected static ?array $fillable = ['name'];

    protected ?int $id = null;
    protected ?string $name = null;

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
}