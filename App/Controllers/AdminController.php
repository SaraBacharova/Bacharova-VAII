<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Auth\Role;
use App\Models\Book;
use App\Models\Comment;
use App\Models\User;
use App\Helpers\CoverStorage;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AdminController extends BaseController
{
    private const ROLES = [
        Role::READER => 'Čitateľ',
        Role::MODERATOR => 'Moderátor',
        Role::ADMIN => 'Admin',
    ];

    public function authorize(Request $request, string $action): bool
    {
        return Role::atLeast($this->user, Role::ADMIN);
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'users' => User::getAll(orderBy: '`name`'),
            'roles' => self::ROLES,
            'userCount' => User::getCount(),
            'bookCount' => Book::getCount('`status` = ?', ['approved']),
            'commentCount' => Comment::getCount(),
        ]);
    }

    public function setRole(Request $request): Response
    {
        $target = $this->getOtherUser($request);

        $role = $request->post('role');
        if (!is_string($role) || !isset(self::ROLES[$role])) {
            throw new HttpException(400);
        }

        $target->setRole($role);
        $target->save();
        return $this->redirect($this->url('admin.index'));
    }

    public function delete(Request $request): Response
    {
        $target = $this->getOtherUser($request);
        $avatarPath = $target->getAvatarPath();
        $target->delete();
        CoverStorage::delete($avatarPath);
        return $this->redirect($this->url('admin.index'));
    }

    /** Používateľ z formulára, admin nemôže meniť sám seba (len POST). */
    private function getOtherUser(Request $request): User
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $target = User::getOne((int)$request->post('id'));
        if ($target === null) {
            throw new HttpException(404);
        }
        if ($target->getId() === $this->user->getIdentity()->getId()) {
            throw new HttpException(403);
        }
        return $target;
    }

    public function toggleBlock(Request $request): Response
    {
        $target = $this->getOtherUser($request);
        $target->setIsBlocked(!$target->getIsBlocked());
        $target->save();
        return $this->redirect($this->url('admin.index'));
    }
}