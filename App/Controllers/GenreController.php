<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Auth\Role;
use App\Models\Genre;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Kontrolér žánrov: zoznam, pridanie, úprava a zmazanie (CRUD), len pre moderátora.
 */
class GenreController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return Role::atLeast($this->user, Role::MODERATOR);
    }

    /** Zoznam všetkých žánrov (Read). */
    public function index(Request $request): Response
    {
        return $this->html($this->listData());
    }

    /** Prázdny formulár pre nový žáner. */
    public function add(Request $request): Response
    {
        return $this->html(['genre' => new Genre(), 'errors' => []], 'form');
    }

    /** Formulár predvyplnený údajmi existujúceho žánru. */
    public function edit(Request $request): Response
    {
        $genre = $this->getGenreOr404((int)$request->value('id'));
        return $this->html(['genre' => $genre, 'errors' => []], 'form');
    }

    /** Uloženie žánru z formulára (Create aj Update). */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        // id > 0 znamená úpravu existujúceho žánru, inak ide o nový
        $id = (int)$request->post('id');
        $genre = $id > 0 ? $this->getGenreOr404($id) : new Genre();
        $genre->setName(trim((string)$request->post('name')));

        $errors = $this->validate($genre);
        if (count($errors) > 0) {
            return $this->html(['genre' => $genre, 'errors' => $errors], 'form');
        }

        $genre->save();
        return $this->redirect($this->url('genre.index'));
    }

    /** Zmazanie žánru (Delete). Z kníh sa odstráni sám, vďaka CASCADE v databáze. */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $genre = $this->getGenreOr404((int)$request->post('id'));
        $genre->delete();
        return $this->redirect($this->url('genre.index'));
    }

    /** Dáta pre zoznam: žánre a počet kníh v každom z nich. */
    private function listData(): array
    {
        $counts = [];
        $rows = Genre::executeRawSQL('SELECT `genreId`, COUNT(*) AS cnt FROM `bookGenres` GROUP BY `genreId`');
        foreach ($rows as $row) {
            $counts[(int)$row['genreId']] = (int)$row['cnt'];
        }
        return ['genres' => Genre::getAll(orderBy: '`name`'), 'bookCounts' => $counts];
    }

    private function getGenreOr404(int $id): Genre
    {
        $genre = Genre::getOne($id);
        if ($genre === null) {
            throw new HttpException(404);
        }
        return $genre;
    }

    private function validate(Genre $genre): array
    {
        $errors = [];
        $name = $genre->getName();
        if ($name === null || $name === '') {
            $errors[] = 'Názov žánru nesmie byť prázdny.';
        } elseif (mb_strlen($name) > 100) {
            $errors[] = 'Názov žánru môže mať najviac 100 znakov.';
        } else {
            // názov musí byť jedinečný (porovnanie v databáze nerozlišuje veľké a malé písmená)
            foreach (Genre::getAll('`name` = ?', [$name]) as $existing) {
                if ($existing->getId() !== $genre->getId()) {
                    $errors[] = 'Žáner s týmto názvom už existuje.';
                    break;
                }
            }
        }
        return $errors;
    }
}