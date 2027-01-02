<?php
// Vytvorené s pomocou AI

/** @var string $name */
/** @var string $email */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1>Registrácia</h1>

<?php if (count($errors) > 0) { ?>
    <div class="errors">
        <?php foreach ($errors as $error) { ?>
            <p><?= e($error) ?></p>
        <?php } ?>
    </div>
<?php } ?>

<form method="post" action="<?= $link->url('auth.register') ?>" class="book-form">
    <label for="name">Meno</label>
    <input type="text" id="name" name="name" maxlength="100" required autofocus value="<?= e($name) ?>">

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" maxlength="190" required value="<?= e($email) ?>">

    <label for="password">Heslo (aspoň 8 znakov)</label>
    <input type="password" id="password" name="password" minlength="8" required>

    <label for="passwordRepeat">Heslo znova</label>
    <input type="password" id="passwordRepeat" name="passwordRepeat" minlength="8" required>

    <div class="form-buttons">
        <button type="submit" class="btn">Vytvoriť účet</button>
    </div>
</form>

<p>Už máš účet? <a href="<?= $link->url('auth.login') ?>">Prihlás sa</a>.</p>