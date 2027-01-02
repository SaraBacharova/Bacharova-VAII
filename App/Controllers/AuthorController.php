<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Auth\Role;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Kontrolér autorov: zoznam, pridanie, úprava a zmazanie (CRUD).
 */
class AuthorController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return Role::atLeast($this->user, Role::MODERATOR);
    }

    /** Zoznam všetkých autorov (Read). */
    public function index(Request $request): Response
    {
        return $this->html($this->listData());
    }

    /** Prázdny formulár pre nového autora. */
    public function add(Request $request): Response
    {
        return $this->html(['author' => new Author(), 'errors' => []], 'form');
    }

    /** Formulár predvyplnený údajmi existujúceho autora. */
    public function edit(Request $request): Response
    {
        $author = $this->getAuthorOr404((int)$request->value('id'));
        return $this->html(['author' => $author, 'errors' => []], 'form');
    }

    /** Uloženie autora z formulára (Create aj Update). */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        // id > 0 znamená úpravu existujúceho autora, inak ide o nového
        $id = (int)$request->post('id');
        $author = $id > 0 ? $this->getAuthorOr404($id) : new Author();

        $author->setName(trim((string)$request->post('name')));
        $bio = trim((string)$request->post('bio'));
        $author->setBio($bio === '' ? null : $bio);

        $errors = $this->validate($author);
        if (count($errors) > 0) {
            return $this->html(['author' => $author, 'errors' => $errors], 'form');
        }

        $author->save();
        return $this->redirect($this->url('author.index'));
    }

    /** Zmazanie autora (Delete). Autora, ktorý má knihy, zmazať nejde. */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $author = $this->getAuthorOr404((int)$request->post('id'));

        if (Book::getCount('authorId = ?', [$author->getId()]) > 0) {
            $data = $this->listData();
            $data['error'] = 'Autora „' . $author->getName() . '“ nemožno zmazať, má priradené knihy.';
            return $this->html($data, 'index');
        }

        $author->delete();
        return $this->redirect($this->url('author.index'));
    }

    /** Dáta pre zoznam: autori a počet kníh každého z nich. */
    private function listData(): array
    {
        $authors = Author::getAll(orderBy: '`name`');
        $bookCounts = [];
        foreach ($authors as $author) {
            $bookCounts[$author->getId()] = Book::getCount('authorId = ?', [$author->getId()]);
        }
        return ['authors' => $authors, 'bookCounts' => $bookCounts, 'error' => null];
    }

    private function getAuthorOr404(int $id): Author
    {
        $author = Author::getOne($id);
        if ($author === null) {
            throw new HttpException(404);
        }
        return $author;
    }

    private function validate(Author $author): array
    {
        $errors = [];
        if ($author->getName() === '') {
            $errors[] = 'Meno autora nesmie byť prázdne.';
        } elseif (mb_strlen($author->getName()) > 150) {
            $errors[] = 'Meno autora môže mať najviac 150 znakov.';
        }

        if (mb_strlen($author->getBio() ?? '') > 5000) {
            $errors[] = 'Biografia môže mať najviac 5000 znakov.';
        }

        return $errors;
    }
}