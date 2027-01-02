<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Genre $genre */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1><?= $genre->getId() ? 'Úprava žánru' : 'Nový žáner' ?></h1>

<?php if (count($errors) > 0) { ?>
    <div class="errors">
        <?php foreach ($errors as $error) { ?>
            <p><?= e($error) ?></p>
        <?php } ?>
    </div>
<?php } ?>

<form method="post" action="<?= $link->url('genre.save') ?>" class="book-form">
    <input type="hidden" name="id" value="<?= $genre->getId() ?>">

    <label for="name">Názov</label>
    <input type="text" id="name" name="name" maxlength="100" required value="<?= e($genre->getName()) ?>">

    <div class="form-buttons">
        <button type="submit" class="btn">Uložiť</button>
        <a href="<?= $link->url('genre.index') ?>" class="btn">Späť</a>
    </div>
</form>