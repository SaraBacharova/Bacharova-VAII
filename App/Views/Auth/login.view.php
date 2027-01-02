<?php
// Vytvorené s pomocou AI

/** @var string|null $message */
/** @var string $email */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Prihlásenie</h1>

<?php if ($message !== null) { ?>
    <div class="errors">
        <p><?= e($message) ?></p>
    </div>
<?php } ?>

<form method="post" action="<?= $link->url('auth.login') ?>" class="book-form">
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" maxlength="190" required autofocus value="<?= e($email) ?>">

    <label for="password">Heslo</label>
    <input type="password" id="password" name="password" required>

    <div class="form-buttons">
        <button type="submit" class="btn">Prihlásiť sa</button>
    </div>
</form>

<p>Nemáš účet? <a href="<?= $link->url('auth.register') ?>">Zaregistruj sa</a>.</p>