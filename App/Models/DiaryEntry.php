<?php

// Vytvorené s pomocou AI

namespace App\Models;

use Framework\Core\Model;

/**
 * Záznam o knihe v osobnom denníku používateľa (tabuľka `diaryEntries`).
 */
class DiaryEntry extends Model
{
    // názov tabuľky sa neodvodí správne (diaryentries), preto ho zadávame ručne
    protected static ?string $tableName = 'diaryEntries';
    protected static ?array $fillable = [];

    protected ?int $id = null;
    protected ?int $userId = null;
    protected ?int $bookId = null;
    protected ?string $status = null;
    protected ?int $rating = null;
    protected ?string $privateNote = null;
    protected ?string $startedAt = null;
    protected ?string $finishedAt = null;

    public function getId(): ?int { return $this->id; }

    public function getUserId(): ?int { return $this->userId; }
    public function setUserId(int $userId): void { $this->userId = $userId; }

    public function getBookId(): ?int { return $this->bookId; }
    public function setBookId(int $bookId): void { $this->bookId = $bookId; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getRating(): ?int { return $this->rating; }
    public function setRating(?int $rating): void { $this->rating = $rating; }

    public function getPrivateNote(): ?string { return $this->privateNote; }
    public function setPrivateNote(?string $privateNote): void { $this->privateNote = $privateNote; }

    public function getStartedAt(): ?string { return $this->startedAt; }
    public function setStartedAt(?string $startedAt): void { $this->startedAt = $startedAt; }

    public function getFinishedAt(): ?string { return $this->finishedAt; }
    public function setFinishedAt(?string $finishedAt): void { $this->finishedAt = $finishedAt; }

    /** Kniha, ku ktorej záznam patrí (alebo null). */
    public function getBook(): ?Book
    {
        return $this->bookId === null ? null : Book::getOne($this->bookId);
    }
}