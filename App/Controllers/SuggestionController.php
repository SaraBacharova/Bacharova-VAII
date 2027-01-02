<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Auth\Role;
use App\Helpers\CoverStorage;
use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use App\Models\Genre;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Návrhy nových kníh: čitateľ ich posiela, moderátor ich schvaľuje alebo zamieta.
 */
class SuggestionController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        // schvaľovanie je len pre moderátora, ostatné akcie pre každého prihláseného
        if (in_array($action, ['pending', 'approve', 'reject'], true)) {
            return Role::atLeast($this->user, Role::MODERATOR);
        }
        return $this->user->isLoggedIn();
    }

    /** Moje návrhy: knihy, ktoré prihlásený používateľ navrhol. */
    public function index(Request $request): Response
    {
        $books = Book::getAll(
            '`createdBy` = ?',
            [(int)$this->user->getIdentity()->getId()],
            '`id` DESC'
        );
        return $this->html(['books' => $books]);
    }

    /** Prázdny formulár na návrh knihy. */
    public function add(Request $request): Response
    {
        return $this->html($this->formData(new Book(), []), 'form');
    }

    /** Uloženie návrhu: kniha dostane stav "pending" a v katalógu sa nezobrazí. */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $book = new Book();
        $book->setTitle(trim((string)$request->post('title')));
        $book->setDescription(trim((string)$request->post('description')));

        $year = filter_var($request->post('year'), FILTER_VALIDATE_INT);
        $pages = filter_var($request->post('pages'), FILTER_VALIDATE_INT);
        $book->setYear($year === false ? null : $year);
        $book->setPages($pages === false ? null : $pages);
        $genreIds = Book::parseGenreIds($request->post('genres'));

        $authorChoice = $request->post('authorId');
        if ($authorChoice === 'other') {
            // kniha od autora, ktorý ešte nie je v katalógu
            $newAuthorName = trim((string)$request->post('newAuthor'));
            $existing = $newAuthorName !== '' ? Author::getAll('`name` = ?', [$newAuthorName]) : [];
            if (count($existing) > 0) {
                $book->setAuthorId($existing[0]->getId()); // taký autor/ka už existuje
            } else {
                $book->setAuthorId(null);
                $book->setSuggestedAuthor($newAuthorName);
            }
        } else {
            $authorId = filter_var($authorChoice, FILTER_VALIDATE_INT);
            $book->setAuthorId($authorId === false ? null : $authorId);
        }

        $errors = $book->validate();

        $cover = $request->file('cover');
        $hasCover = $cover !== null && $cover->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasCover) {
            $coverError = CoverStorage::validate($cover);
            if ($coverError !== null) {
                $errors[] = $coverError;
            }
        }

        if (count($errors) > 0) {
            return $this->html($this->formData($book, $errors, $genreIds), 'form');
        }

        // stav a autora návrhu určuje server, nikdy formulár
        $book->setStatus('pending');
        $book->setCreatedBy((int)$this->user->getIdentity()->getId());

        if ($hasCover) {
            $coverPath = CoverStorage::store($cover);
            if ($coverPath === null) {
                $errors[] = 'Obálku sa nepodarilo uložiť na server.';
                return $this->html($this->formData($book, $errors, $genreIds), 'form');
            }
            $book->setCoverPath($coverPath);
        }

        $book->save();
        $book->setGenres($genreIds);
        return $this->redirect($this->url('suggestion.index'));
    }

    /** Moderátor: zoznam návrhov čakajúcich na schválenie. */
    public function pending(Request $request): Response
    {
        $rows = [];
        foreach (Book::getAll('`status` = ?', ['pending'], '`id`') as $book) {
            $rows[] = [
                'book' => $book,
                'author' => $book->getAuthor(),
                'submitter' => $book->getCreatedBy() !== null ? User::getOne($book->getCreatedBy()) : null,
            ];
        }
        return $this->html(['rows' => $rows]);
    }

    /** Moderátor: schválenie návrhu, kniha sa objaví v katalógu. */
    public function approve(Request $request): Response
    {
        $book = $this->getPendingBookOr404($request);

        // nový autor/ka sa do katalógu zapíše až teraz, pri schválení knihy
        $suggested = $book->getSuggestedAuthor();
        if ($book->getAuthorId() === null && $suggested !== null && $suggested !== '') {
            $found = Author::getAll('`name` = ?', [$suggested]);
            if (count($found) > 0) {
                $author = $found[0];
            } else {
                $author = new Author();
                $author->setName($suggested);
                $author->setBio(null);
                $author->save();
            }
            $book->setAuthorId($author->getId());
        }
        if ($book->getAuthorId() === null) {
            throw new HttpException(400); // kniha bez autora sa schváliť nedá
        }

        $book->setSuggestedAuthor(null);
        $book->setStatus('approved');
        $book->save();
        return $this->redirect($this->url('suggestion.pending'));
    }

    /** Moderátor: zamietnutie návrhu, kniha sa zmaže aj s obálkou. */
    public function reject(Request $request): Response
    {
        $book = $this->getPendingBookOr404($request);
        $coverPath = $book->getCoverPath();
        $book->delete();
        CoverStorage::delete($coverPath);
        return $this->redirect($this->url('suggestion.pending'));
    }

    /** Nájde návrh podľa id z POST; schváliť či zamietnuť sa dá len kniha, ktorá čaká na schválenie. */
    private function getPendingBookOr404(Request $request): Book
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $book = Book::getOne((int)$request->post('id'));
        if ($book === null || $book->getStatus() !== 'pending') {
            throw new HttpException(404);
        }
        return $book;
    }

    private function formData(Book $book, array $errors, ?array $selectedGenreIds = null): array
    {
        return [
            'book' => $book,
            'errors' => $errors,
            'authors' => Author::getAll(orderBy: '`name`'),
            'genres' => Genre::getAll(orderBy: '`name`'),
            'selectedGenreIds' => $selectedGenreIds ?? [],
        ];
    }
}