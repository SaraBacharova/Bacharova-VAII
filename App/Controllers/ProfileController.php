<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Helpers\CoverStorage;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ProfileController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        return $this->show($this->currentUser());
    }

    public function saveName(Request $request): Response
    {
        $user = $this->postUser($request);
        $name = trim($this->text($request, 'name'));
        if ($name === '' || mb_strlen($name) > 100) {
            return $this->show($user, ['Meno musí mať 1 až 100 znakov.']);
        }
        $user->setName($name);
        $user->save();
        return $this->redirect($this->url('profile.index'));
    }

    public function saveAvatar(Request $request): Response
    {
        $user = $this->postUser($request);
        $file = $request->file('avatar');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $this->show($user, ['Vyber obrázok.']);
        }

        $error = CoverStorage::validate($file);
        if ($error !== null) {
            return $this->show($user, [$error]);
        }

        $path = CoverStorage::store($file, 'avatars');
        if ($path === null) {
            return $this->show($user, ['Obrázok sa nepodarilo uložiť.']);
        }

        $oldPath = $user->getAvatarPath();
        $user->setAvatarPath($path);
        $user->save();
        CoverStorage::delete($oldPath);
        return $this->redirect($this->url('profile.index'));
    }

    public function changePassword(Request $request): Response
    {
        $user = $this->postUser($request);
        $current = $this->text($request, 'currentPassword');
        $new = $this->text($request, 'newPassword');

        $errors = [];
        if (!password_verify($current, $user->getPasswordHash())) {
            $errors[] = 'Súčasné heslo nie je správne.';
        }
        if (mb_strlen($new) < 8 || strlen($new) > 72) {
            $errors[] = 'Nové heslo musí mať 8 až 72 znakov.';
        }
        if ($new !== $this->text($request, 'repeatPassword')) {
            $errors[] = 'Heslá sa nezhodujú.';
        }
        if (count($errors) > 0) {
            return $this->show($user, $errors);
        }

        $user->setPasswordHash(password_hash($new, PASSWORD_DEFAULT));
        $user->save();
        session_regenerate_id(true);
        return $this->show($user, [], 'Heslo bolo zmenené.');
    }

    private function show(User $profile, array $errors = [], ?string $message = null): Response
    {
        return $this->html(compact('profile', 'errors', 'message'), 'index');
    }

    private function currentUser(): User
    {
        return User::getOne($this->user->getIdentity()->getId());
    }

    private function postUser(Request $request): User
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        return $this->currentUser();
    }

    private function text(Request $request, string $key): string
    {
        $value = $request->post($key);
        return is_string($value) ? $value : '';
    }
}