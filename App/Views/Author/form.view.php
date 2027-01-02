<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Author $author */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1><?= $author->getId() ? 'Úprava autora' : 'Nový autor' ?></h1>

<?php if (count($errors) > 0) { ?>
    <div class="errors">
        <?php foreach ($errors as $error) { ?>
            <p><?= e($error) ?></p>
        <?php } ?>
    </div>
<?php } ?>

<form method="post" action="<?= $link->url('author.save') ?>" class="book-form">
    <input type="hidden" name="id" value="<?= $author->getId() ?>">

    <label for="name">Meno</label>
    <input type="text" id="name" name="name" maxlength="150" required value="<?= e($author->getName()) ?>">

    <label for="bio">Biografia</label>
    <textarea id="bio" name="bio" rows="5" maxlength="5000"><?= e($author->getBio()) ?></textarea>

    <div class="form-buttons">
        <button type="submit" class="btn">Uložiť</button>
        <a href="<?= $link->url('author.index') ?>" class="btn">Späť</a>
    </div>
</form>