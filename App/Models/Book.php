<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Model knihy v katalógu (tabuľka `books`).
 */
class Book extends Model
{
    protected static ?array $fillable = ['title', 'authorId', 'description'];

    protected ?int $id = null;
    protected ?string $title = null;
    protected ?int $authorId = null;
    protected ?int $year = null;
    protected ?int $pages = null;
    protected ?string $description = null;
    protected ?string $coverPath = null;
    protected ?string $status = null;
    protected ?int $createdBy = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getAuthorId(): ?int
    {
        return $this->authorId;
    }

    public function setAuthorId(?int $authorId): void
    {
        $this->authorId = $authorId;
    }

    /** Vráti autora tejto knihy (načíta ho z tabuľky authors) alebo null. */
    public function getAuthor(): ?Author
    {
        return $this->authorId === null ? null : Author::getOne($this->authorId);
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(?int $year): void
    {
        $this->year = $year;
    }

    public function getPages(): ?int
    {
        return $this->pages;
    }

    public function setPages(?int $pages): void
    {
        $this->pages = $pages;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getCoverPath(): ?string
    {
        return $this->coverPath;
    }

    public function setCoverPath(?string $coverPath): void
    {
        $this->coverPath = $coverPath;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function getCreatedBy(): ?int
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?int $createdBy): void
    {
        $this->createdBy = $createdBy;
    }

    /** Vráti žánre tejto knihy (zoradené podľa názvu). */
    public function getGenres(): array
    {
        if ($this->id === null) {
            return [];
        }
        return Genre::getAll(
            '`id` IN (SELECT `genreId` FROM `bookGenres` WHERE `bookId` = ?)',
            [$this->id],
            '`name`'
        );
    }

    /** Priemerné hodnotenie knihy z denníkov používateľov: ['average' => ?float, 'count' => int]. */
    public function getRatingStats(): array
    {
        $rows = static::executeRawSQL(
            'SELECT AVG(`rating`) AS average, COUNT(`rating`) AS cnt FROM `diaryEntries` WHERE `bookId` = ?',
            [$this->id]
        );
        $count = (int)($rows[0]['cnt'] ?? 0);
        return [
            'average' => $count > 0 ? (float)$rows[0]['average'] : null,
            'count' => $count,
        ];
    }
}