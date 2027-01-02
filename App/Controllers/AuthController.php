<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Auth\Role;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    private const PASSWORD_MAX_BYTES = 72; // bcrypt ignoruje dlhšie
    private const PASSWORD_MIN_LENGTH = 8;

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('auth.login'));
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $email = '';
        $message = null;
        if ($request->isPost()) {
            $email = $this->text($request, 'email');
            $password = $this->text($request, 'password', trim: false);

            if ($this->app->getAuthenticator()->login($email, $password)) {
                return $this->redirect($this->url('home.index'));
            }
            $message = 'Nesprávny e-mail alebo heslo, prípadne je účet zablokovaný.';
        }

        return $this->html(compact('message', 'email'));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $name = '';
        $email = '';
        $errors = [];

        if ($request->isPost()) {
            $name = $this->text($request, 'name');
            $email = mb_strtolower($this->text($request, 'email'));
            $password = $this->text($request, 'password', trim: false);
            $passwordRepeat = $this->text($request, 'passwordRepeat', trim: false);

            $errors = $this->validateRegistration($name, $email, $password, $passwordRepeat);

            if (count($errors) === 0) {
                $user = new User();
                $user->setName($name);
                $user->setEmail($email);
                $user->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));
                $user->setRole(Role::READER); // rola nikdy z requestu
                $user->setCreatedAt(date('Y-m-d H:i:s'));

                try {
                    $user->save();
                } catch (Exception $exception) {
                    if (User::getCount('`email` = ?', [$email]) === 0) {
                        throw $exception;
                    }
                    $errors[] = 'Používateľ s týmto e-mailom už existuje.';
                }

                if (count($errors) === 0) {
                    $this->app->getAuthenticator()->login($email, $password);
                    return $this->redirect($this->url('home.index'));
                }
            }
        }

        return $this->html(compact('name', 'email', 'errors'));
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }

    private function text(Request $request, string $key, bool $trim = true): string
    {
        $value = $request->post($key);
        if (!is_string($value)) {
            return '';
        }
        return $trim ? trim($value) : $value;
    }

    private function validateRegistration(string $name, string $email, string $password, string $passwordRepeat): array
    {
        $errors = [];

        if ($name === '') {
            $errors[] = 'Meno nesmie byť prázdne.';
        } elseif (mb_strlen($name) > 100) {
            $errors[] = 'Meno môže mať najviac 100 znakov.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Zadaj platný e-mail.';
        } elseif (mb_strlen($email) > 190) {
            $errors[] = 'E-mail môže mať najviac 190 znakov.';
        } elseif (User::getCount('`email` = ?', [$email]) > 0) {
            $errors[] = 'Používateľ s týmto e-mailom už existuje.';
        }

        if (mb_strlen($password) < self::PASSWORD_MIN_LENGTH) {
            $errors[] = 'Heslo musí mať aspoň ' . self::PASSWORD_MIN_LENGTH . ' znakov.';
        } elseif (strlen($password) > self::PASSWORD_MAX_BYTES) {
            $errors[] = 'Heslo môže mať najviac ' . self::PASSWORD_MAX_BYTES . ' bajtov.';
        } elseif ($password !== $passwordRepeat) {
            $errors[] = 'Heslá sa nezhodujú.';
        }

        return $errors;
    }
}