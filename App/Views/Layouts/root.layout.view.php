<?php
// Vytvorené s pomocou AI

use App\Auth\Role;

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>

<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Čitateľský denník</title>
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $link->asset('favicons/logo.svg') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/styl.css') ?>">
</head>
<body>
<header>
    <a href="<?= $link->url('home.index') ?>">
        <img src="<?= $link->asset('images/logo.svg') ?>" alt="Logo Čitateľského denníka" width="40" height="40">
    </a>

    <h2>Čitateľský denník</h2>

    <nav>
        <a href="<?= $link->url('book.index') ?>">Katalóg</a>
    </nav>

    <form class="search" action="?" method="get">
        <input type="hidden" name="c" value="book">
        <input type="search" name="q" placeholder="Vyhľadávanie" aria-label="Vyhľadávanie">
        <button type="submit" aria-label="Hľadať">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
        </button>
    </form>

    <div class="login">
        <?php if ($user->isLoggedIn()) { ?>
            <details class="user-menu">
                <summary><?= e($user->getName()) ?></summary>
                <div class="user-menu-list">
                    <a href="<?= $link->url('profile.index') ?>">Profil</a>
                    <a href="<?= $link->url('diary.index') ?>">Môj denník</a>
                    <a href="<?= $link->url('suggestion.index') ?>">Moje návrhy kníh</a>

                    <?php if (Role::atLeast($user, Role::MODERATOR)) { ?>
                        <a href="<?= $link->url('suggestion.pending') ?>">Návrhy na schválenie</a>
                    <?php } ?>
                    <?php if (Role::atLeast($user, Role::MODERATOR)) { ?>
                        <a href="<?= $link->url('author.index') ?>">Autori</a>
                        <a href="<?= $link->url('genre.index') ?>">Žánre</a>
                    <?php } ?>
                    <?php if (Role::atLeast($user, Role::ADMIN)) { ?>
                        <a href="<?= $link->url('admin.index') ?>">Administrácia</a>
                    <?php } ?>
                    <a href="<?= $link->url('statistics.index') ?>">Štatistika</a>
                    <a href="<?= $link->url('auth.logout') ?>">Odhlásiť</a>
                </div>
            </details>
        <?php } else { ?>
            <a href="<?= $link->url('auth.login') ?>">Prihlásiť</a>
            <a href="<?= $link->url('auth.register') ?>">Registrovať</a>
        <?php } ?>
    </div>
</header>

<main>
    <?= $contentHTML ?>
</main>

<footer>
    <p>© Čitateľský denník</p>
</footer>
<script src="<?= $link->asset('js/catalog.js') ?>"></script>
<script src="<?= $link->asset('js/diary.js') ?>"></script>
<script src="<?= $link->asset('js/comments.js') ?>"></script>
<script src="<?= $link->asset('js/cover-upload.js') ?>"></script>
<script src="<?= $link->asset('js/suggestion-form.js') ?>"></script>
<script src="<?= $link->asset('js/password-check.js') ?>"></script>
</body>
</html>