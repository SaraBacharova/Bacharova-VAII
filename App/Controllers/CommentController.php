<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Auth\Role;
use App\Models\Book;
use App\Models\Comment;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class CommentController extends BaseController
{
    private const MAX_LENGTH = 1000;

    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /** Komentáre nemajú vlastnú stránku, preto presmerujeme do katalógu. */
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('book.index'));
    }

    /** Pridanie komentára pod knihu (len POST), vráti JSON s novým komentárom. */
    public function add(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $book = Book::getOne((int)$request->post('bookId'));
        if ($book === null || $book->getStatus() !== 'approved') {
            throw new HttpException(404);
        }

        $text = $request->post('text');
        $text = is_string($text) ? trim($text) : '';
        if ($text === '') {
            return $this->json(['ok' => false, 'error' => 'Komentár nemôže byť prázdny.']);
        }
        if (mb_strlen($text) > self::MAX_LENGTH) {
            return $this->json(['ok' => false, 'error' => 'Komentár môže mať najviac ' . self::MAX_LENGTH . ' znakov.']);
        }

        $userId = (int)$this->user->getIdentity()->getId();

        $comment = new Comment();
        $comment->setBookId($book->getId());
        $comment->setUserId($userId);
        $comment->setText($text);
        $comment->setCreatedAt(date('Y-m-d H:i:s'));
        $comment->save();

        $author = User::getOne($userId);
        return $this->json([
            'ok' => true,
            'comment' => [
                'id' => $comment->getId(),
                'author' => $author?->getName() ?? '',
                'createdAt' => date('d.m.Y H:i', strtotime($comment->getCreatedAt())),
                'text' => $comment->getText(),
            ],
        ]);
    }

    /** Úprava vlastného komentára (len POST), vráti JSON. */
    public function update(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $comment = Comment::getOne((int)$request->post('id'));
        if ($comment === null) {
            throw new HttpException(404);
        }
        if ((int)$comment->getUserId() !== (int)$this->user->getIdentity()->getId()) {
            throw new HttpException(403);
        }

        $text = $request->post('text');
        $text = is_string($text) ? trim($text) : '';
        if ($text === '' || mb_strlen($text) > self::MAX_LENGTH) {
            return $this->json(['ok' => false, 'error' => 'Komentár musí mať 1 až ' . self::MAX_LENGTH . ' znakov.']);
        }

        $comment->setText($text);
        $comment->save();
        return $this->json(['ok' => true, 'text' => $text]);
    }

    /** Zmazanie komentára: vlastný smie zmazať autor, ľubovoľný moderátor a admin. */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $comment = Comment::getOne((int)$request->post('id'));
        if ($comment === null) {
            throw new HttpException(404);
        }

        $isOwner = (int)$comment->getUserId() === (int)$this->user->getIdentity()->getId();
        if (!$isOwner && !Role::atLeast($this->user, Role::MODERATOR)) {
            throw new HttpException(403);
        }

        $comment->delete();
        return $this->json(['ok' => true]);
    }
}