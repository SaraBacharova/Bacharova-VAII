<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Models\DiaryEntry;
use App\Models\Book;
use Framework\Http\HttpException;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;


class DiaryController extends BaseController
{
    /** Povolené stavy v denníku: hodnota v databáze => text pre používateľa. */
    private const STATUSES = [
        'want' => 'Chcem čítať',
        'reading' => 'Čítam',
        'read' => 'Prečítané',
    ];

    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /** Denník prihláseného používateľa, zobrazený je jeden zoznam podľa stavu. */
    public function index(Request $request): Response
    {
        $status = $request->get('status');
        if (!is_string($status) || !isset(self::STATUSES[$status])) {
            $status = 'reading'; // predvolená karta
        }

        // vlastné id berieme z prihlásenia, nikdy z adresy alebo formulára
        $userId = $this->user->getIdentity()->getId();

        $entries = DiaryEntry::getAll(
            '`userId` = ? AND `status` = ?',
            [$userId, $status],
            '`id` DESC'
        );

        $rows = [];
        foreach ($entries as $entry) {
            $book = $entry->getBook();
            if ($book === null) {
                continue;
            }
            $rows[] = [
                'entry' => $entry,
                'book' => $book,
                'author' => $book->getAuthor(),
            ];
        }

        return $this->html([
            'rows' => $rows,
            'statuses' => self::STATUSES,
            'currentStatus' => $status,
        ]);
    }

    /** Pridanie knihy do denníka (stav "chcem čítať"), len cez POST. */
    public function add(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $book = Book::getOne((int)$request->post('bookId'));
        if ($book === null || $book->getStatus() !== 'approved') {
            throw new HttpException(404);
        }

        $userId = $this->user->getIdentity()->getId();

        // dvojica (používateľ, kniha) je v databáze UNIQUE, preto najprv zistíme, či záznam už existuje
        $existing = DiaryEntry::getAll('`userId` = ? AND `bookId` = ?', [$userId, $book->getId()]);
        if (count($existing) === 0) {
            $entry = new DiaryEntry();
            $entry->setUserId($userId);
            $entry->setBookId($book->getId());
            $entry->setStatus('want');
            $entry->save();
        }

        return $this->redirect($this->url('book.detail', ['id' => $book->getId()]));
    }

    /** Nájde záznam z denníka podľa id a overí, že patrí prihlásenému používateľovi (len POST). */
    private function getOwnEntryOr404(Request $request): DiaryEntry
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $entry = DiaryEntry::getOne((int)$request->post('id'));
        if ($entry === null || (int)$entry->getUserId() !== (int)$this->user->getIdentity()->getId()) {
            throw new HttpException(404); // cudzí záznam sa tvári, že neexistuje
        }
        return $entry;
    }

    /** Zmena stavu knihy v denníku. */
    public function setStatus(Request $request): Response
    {
        $entry = $this->getOwnEntryOr404($request);

        $status = $request->post('status');
        if (!is_string($status) || !isset(self::STATUSES[$status])) {
            throw new HttpException(400);
        }

        // dátumy sa dopĺňajú podľa stavu
        $today = date('Y-m-d');
        if ($status === 'want') {
            $entry->setStartedAt(null);
            $entry->setFinishedAt(null);
        } elseif ($status === 'reading') {
            $entry->setStartedAt($entry->getStartedAt() ?? $today);
            $entry->setFinishedAt(null);
        } else { // read
            $entry->setStartedAt($entry->getStartedAt() ?? $today);
            $entry->setFinishedAt($entry->getFinishedAt() ?? $today);
        }

        $entry->setStatus($status);
        $entry->save();
        return $this->json(['ok' => true, 'status' => $status]);
    }

    /** Hodnotenie 1 až 5, hodnota 0 hodnotenie zruší. */
    public function setRating(Request $request): Response
    {
        $entry = $this->getOwnEntryOr404($request);

        $rating = filter_var($request->post('rating'), FILTER_VALIDATE_INT);
        if ($rating === false || $rating < 0 || $rating > 5) {
            throw new HttpException(400);
        }

        $entry->setRating($rating === 0 ? null : $rating);
        $entry->save();
        return $this->json(['ok' => true, 'rating' => $rating]);
    }

    /** Uloženie súkromnej poznámky. */
    public function saveNote(Request $request): Response
    {
        $entry = $this->getOwnEntryOr404($request);

        $note = $request->post('note');
        if (!is_string($note)) {
            throw new HttpException(400);
        }
        $note = trim($note);
        if (mb_strlen($note) > 2000) {
            throw new HttpException(400);
        }

        $entry->setPrivateNote($note === '' ? null : $note);
        $entry->save();
        return $this->json(['ok' => true]);
    }

    /** Odstránenie knihy zo zoznamu denníka. */
    public function remove(Request $request): Response
    {
        $entry = $this->getOwnEntryOr404($request);
        $entry->delete();
        return $this->json(['ok' => true]);
    }
}