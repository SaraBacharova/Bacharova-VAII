<?php

// Vytvorené s pomocou AI

namespace App\Models;

use Framework\Core\Model;

/**
 * Verejný komentár pod knihou (tabuľka `comments`).
 */
class Comment extends Model
{
    protected static ?array $fillable = [];

    protected ?int $id = null;
    protected ?int $bookId = null;
    protected ?int $userId = null;
    protected ?string $text = null;
    protected ?string $createdAt = null;

    public function getId(): ?int { return $this->id; }

    public function getBookId(): ?int { return $this->bookId; }
    public function setBookId(int $bookId): void { $this->bookId = $bookId; }

    public function getUserId(): ?int { return $this->userId; }
    public function setUserId(int $userId): void { $this->userId = $userId; }

    public function getText(): ?string { return $this->text; }
    public function setText(string $text): void { $this->text = $text; }

    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function setCreatedAt(string $createdAt): void { $this->createdAt = $createdAt; }

    /** Autor komentára (alebo null). */
    public function getAuthor(): ?User
    {
        return $this->userId === null ? null : User::getOne($this->userId);
    }
}