<?php

// Vytvorené s pomocou AI

namespace App\Models;

use Framework\Core\Model;
use Framework\DB\Connection;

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
    protected ?string $suggestedAuthor = null;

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

    public function getSuggestedAuthor(): ?string
    {
        return $this->suggestedAuthor;
    }

    public function setSuggestedAuthor(?string $suggestedAuthor): void
    {
        $this->suggestedAuthor = $suggestedAuthor;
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

    /** Nastaví žánre knihy: stará väzba sa zmaže a uložia sa nové (kniha už musí mať id). */
    public function setGenres(array $genreIds): void
    {
        if ($this->id === null) {
            return;
        }

        $connection = Connection::getInstance();
        $connection->prepare('DELETE FROM `bookGenres` WHERE `bookId` = ?')->execute([$this->id]);
        foreach ($genreIds as $genreId) {
            $connection->prepare('INSERT INTO `bookGenres` (`bookId`, `genreId`) VALUES (?, ?)')
                ->execute([$this->id, $genreId]);
        }
    }

    /** Z hodnoty z formulára (genres[]) vyberie len platné id existujúcich žánrov. */
    public static function parseGenreIds(mixed $raw): array
    {
        if (!is_array($raw)) {
            return [];
        }

        $validIds = array_map(fn($genre) => $genre->getId(), Genre::getAll());
        $result = [];
        foreach ($raw as $value) {
            $id = filter_var($value, FILTER_VALIDATE_INT);
            if ($id !== false && in_array($id, $validIds, true)) {
                $result[] = $id;
            }
        }
        return array_values(array_unique($result));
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

    /** Overí údaje knihy a vráti zoznam chýb (prázdny zoznam = všetko v poriadku). */
    public function validate(): array
    {
        $errors = [];
        if ($this->getTitle() === null || $this->getTitle() === '') {
            $errors[] = 'Názov knihy nesmie byť prázdny.';
        } elseif (mb_strlen($this->getTitle()) > 200) {
            $errors[] = 'Názov knihy môže mať najviac 200 znakov.';
        }
        if ($this->getAuthorId() === null) {
            // návrh knihy od autora, ktorý ešte nie je v katalógu
            $suggested = $this->getSuggestedAuthor();
            if ($suggested === null || $suggested === '') {
                $errors[] = 'Vyber autora zo zoznamu alebo zadaj meno nového autora/ky.';
            } elseif (mb_strlen($suggested) > 150) {
                $errors[] = 'Meno autora/ky môže mať najviac 150 znakov.';
            }
        } elseif (Author::getOne($this->getAuthorId()) === null) {
            $errors[] = 'Vyber autora zo zoznamu.';
        }
        if ($this->getYear() === null || $this->getYear() < 1 || $this->getYear() > (int)date('Y')) {
            $errors[] = 'Rok vydania musí byť celé číslo od 1 do ' . date('Y') . '.';
        }
        if ($this->getPages() === null || $this->getPages() < 1) {
            $errors[] = 'Počet strán musí byť kladné celé číslo.';
        }

        if ($this->getPages() !== null && $this->getPages() > 20000) {
            $errors[] = 'Počet strán môže byť najviac 20000.';
        }
        if (mb_strlen($this->getDescription() ?? '') > 5000) {
            $errors[] = 'Popis môže mať najviac 5000 znakov.';
        }

        return $errors;
    }
}