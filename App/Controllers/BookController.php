<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Auth\Role;
use App\Models\DiaryEntry;
use App\Models\Comment;
use App\Helpers\CoverStorage;
use App\Models\Genre;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Kontrolér katalógu kníh: zoznam, pridanie, úprava a zmazanie (CRUD).
 */
class BookController extends BaseController
{
    /** Povolené spôsoby triedenia: kľúč z formulára => ORDER BY (pevný zoznam, nie vstup od používateľa). */
    private const SORT_OPTIONS = [
        'newest' => '`id` desc',
        'title' => '`title`',
        'year' => '`year` desc',
        'pages' => '`pages` desc',
    ];

    /** Počet kníh na jednej stránke katalógu. */
    private const PER_PAGE = 10;

    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'search', 'detail'], true)) {
            return true;
        }

        return Role::atLeast($this->user, Role::MODERATOR);
    }

    /** Zoznam kníh (Read), po načítaní stránky s prípadným filtrom z adresy. */
    public function index(Request $request): Response
    {
        $found = $this->findBooks($request);
        return $this->html([
            'books' => $found['books'],
            'total' => $found['total'],
            'page' => $found['page'],
            'pages' => $found['pages'],
            'authors' => Author::getAll(orderBy: '`name`'),
            'genres' => Genre::getAll(orderBy: '`name`'),
            'filters' => $this->readFilters($request),
            'canManage' => Role::atLeast($this->user, Role::MODERATOR),
            'loggedIn' => $this->user->isLoggedIn(),
        ]);
    }

    /** AJAX: vráti JSON so zoznamom kníh podľa filtra (q, authorId, sort). */
    public function search(Request $request): Response
    {
        $authorNames = [];
        foreach (Author::getAll() as $author) {
            $authorNames[$author->getId()] = $author->getName();
        }

        $found = $this->findBooks($request);
        $canManage = Role::atLeast($this->user, Role::MODERATOR);
        $result = [];
        foreach ($found['books'] as $book) {
            $result[] = [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'author' => $authorNames[$book->getAuthorId()] ?? '',
                'year' => $book->getYear(),
                'pages' => $book->getPages(),
                'description' => $book->getDescription(),
                'editUrl' => $canManage ? $this->url('book.edit', ['id' => $book->getId()]) : null,
                'detailUrl' => $this->url('book.detail', ['id' => $book->getId()]),
            ];
        }
        return $this->json([
            'books' => $result,
            'total' => $found['total'],
            'page' => $found['page'],
            'pages' => $found['pages'],
        ]);
    }

    /** Prázdny formulár pre novú knihu. */
    public function add(Request $request): Response
    {
        return $this->html($this->formData(new Book(), []), 'form');
    }

    /** Formulár predvyplnený údajmi existujúcej knihy. */
    public function edit(Request $request): Response
    {
        $book = $this->getBookOr404((int)$request->value('id'));
        return $this->html($this->formData($book, []), 'form');
    }

    /** Uloženie knihy z formulára (Create aj Update). */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        // id > 0 znamená úpravu existujúcej knihy, inak ide o novú knihu
        $id = (int)$request->post('id');
        $book = $id > 0 ? $this->getBookOr404($id) : new Book();

        $book->setTitle(trim((string)$request->post('title')));
        $book->setDescription(trim((string)$request->post('description')));

        // čísla nastavujeme až po kontrole, aby sa do ?int nedostal text
        $authorId = filter_var($request->post('authorId'), FILTER_VALIDATE_INT);
        $year = filter_var($request->post('year'), FILTER_VALIDATE_INT);
        $pages = filter_var($request->post('pages'), FILTER_VALIDATE_INT);
        $book->setAuthorId($authorId === false ? null : $authorId);
        $book->setYear($year === false ? null : $year);
        $book->setPages($pages === false ? null : $pages);

        $genreIds = Book::parseGenreIds($request->post('genres'));

        $errors = $book->validate();

        // obálka je nepovinná, kontroluje sa len ak ju používateľ vybral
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

        // knihu pridanú moderátorom netreba schvaľovať
        if ($id === 0) {
            $book->setStatus('approved');
            $book->setCreatedBy((int)$this->user->getIdentity()->getId());
        }

        $oldCoverPath = $book->getCoverPath();
        if ($hasCover) {
            $newCoverPath = CoverStorage::store($cover);
            if ($newCoverPath === null) {
                $errors[] = 'Obálku sa nepodarilo uložiť na server.';
                return $this->html($this->formData($book, $errors, $genreIds), 'form');
            }
            $book->setCoverPath($newCoverPath);
        }

        $book->save();
        $book->setGenres($genreIds); // až po uložení, kniha už má id

        // starú obálku zmažeme až po úspešnom uložení novej
        if ($hasCover) {
            CoverStorage::delete($oldCoverPath);
        }
        return $this->redirect($this->url('book.index'));
    }

    /** Zmazanie knihy (Delete). */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $book = $this->getBookOr404((int)$request->post('id'));
        $coverPath = $book->getCoverPath();
        $book->delete();
        CoverStorage::delete($coverPath);
        return $this->redirect($this->url('book.index'));
    }

    /** Prečíta a overí hodnoty filtra z adresy. */
    private function readFilters(Request $request): array
    {
        $q = $request->get('q');
        $sort = $request->get('sort');
        return [
            'q' => is_string($q) ? trim($q) : '',
            'authorId' => (int)$request->get('authorId'), // 0 = všetci autori
            'genreId' => (int)$request->get('genreId'),   // 0 = všetky žánre
            'sort' => is_string($sort) && isset(self::SORT_OPTIONS[$sort]) ? $sort : 'newest',
            'page' => max(1, (int)$request->get('page')),
        ];
    }

    /**
     * Nájde knihy podľa filtra, jednu stránku výsledkov (prepared statement, triedenie len z pevného zoznamu).
     * Vráti ['books' => Book[], 'total' => int, 'page' => int, 'pages' => int].
     */
    private function findBooks(Request $request): array
    {
        $filters = $this->readFilters($request);
        $where = ['`status` = \'approved\''];
        $params = [];

        if ($filters['q'] !== '') {
            $where[] = '(`title` LIKE ? OR `authorId` IN (SELECT `id` FROM `authors` WHERE `name` LIKE ?))';
            $params[] = '%' . $filters['q'] . '%';
            $params[] = '%' . $filters['q'] . '%';
        }
        if ($filters['authorId'] > 0) {
            $where[] = '`authorId` = ?';
            $params[] = $filters['authorId'];
        }
        if ($filters['genreId'] > 0) {
            $where[] = '`id` IN (SELECT `bookId` FROM `bookGenres` WHERE `genreId` = ?)';
            $params[] = $filters['genreId'];
        }
        $whereClause = implode(' AND ', $where);

        $total = Book::getCount($whereClause, $params);
        $pages = max(1, (int)ceil($total / self::PER_PAGE));
        $page = min($filters['page'], $pages); // stránka mimo rozsahu sa upraví na poslednú

        // druhé triedenie podľa id drží poradie stabilné aj pri rovnakých hodnotách
        $books = Book::getAll(
            $whereClause,
            $params,
            self::SORT_OPTIONS[$filters['sort']] . ', `id` desc',
            self::PER_PAGE,
            ($page - 1) * self::PER_PAGE
        );

        return ['books' => $books, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    /** Dáta pre formulár: kniha, chyby, zoznam autorov a žánrov a zaškrtnuté žánre. */
    private function formData(Book $book, array $errors, ?array $selectedGenreIds = null): array
    {
        return [
            'book' => $book,
            'errors' => $errors,
            'authors' => Author::getAll(orderBy: '`name`'),
            'genres' => Genre::getAll(orderBy: '`name`'),
            'selectedGenreIds' => $selectedGenreIds ?? array_map(fn($genre) => $genre->getId(), $book->getGenres()),
        ];
    }

    private function getBookOr404(int $id): Book
    {
        $book = Book::getOne($id);
        if ($book === null) {
            throw new HttpException(404);
        }
        return $book;
    }

    /** Detail knihy: údaje, autor, žánre a stav v denníku prihláseného používateľa. */
    public function detail(Request $request): Response
    {
        $book = $this->getBookOr404((int)$request->value('id'));

        // neschválené návrhy smie vidieť len moderátor, ostatným sa tvárime, že neexistujú
        if ($book->getStatus() !== 'approved' && !Role::atLeast($this->user, Role::MODERATOR)) {
            throw new HttpException(404);
        }

        $diaryEntry = null;
        if ($this->user->isLoggedIn()) {
            $found = DiaryEntry::getAll(
                '`userId` = ? AND `bookId` = ?',
                [$this->user->getIdentity()->getId(), $book->getId()]
            );
            $diaryEntry = $found[0] ?? null;
        }

        $ratingStats = $book->getRatingStats();
        $comments = Comment::getAll('`bookId` = ?', [$book->getId()], '`createdAt` DESC, `id` DESC');

        return $this->html([
            'book' => $book,
            'author' => $book->getAuthor(),
            'genres' => $book->getGenres(),
            'canManage' => Role::atLeast($this->user, Role::MODERATOR),
            'loggedIn' => $this->user->isLoggedIn(),
            'diaryEntry' => $diaryEntry,
            'ratingAverage' => $ratingStats['average'],
            'ratingCount' => $ratingStats['count'],
            'comments' => $comments,
            'currentUserId' => $this->user->isLoggedIn() ? (int)$this->user->getIdentity()->getId() : null,
        ]);
    }
}