<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Book $book */
/** @var \App\Models\Author[] $authors */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Genre[] $genres */
/** @var int[] $selectedGenreIds */
?>
<h1><?= $book->getId() ? 'Úprava knihy' : 'Nová kniha' ?></h1>

<?php if (count($errors) > 0) { ?>
    <div class="errors">
        <?php foreach ($errors as $error) { ?>
            <p><?= e($error) ?></p>
        <?php } ?>
    </div>
<?php } ?>

<?php if (count($authors) === 0) { ?>
    <p>Najprv pridaj aspoň jedného autora.
        <a href="<?= $link->url('author.add') ?>" class="btn">Pridať autora</a></p>
<?php } ?>

<form method="post" action="<?= $link->url('book.save') ?>" class="book-form" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $book->getId() ?>">

    <label for="title">Názov</label>
    <input type="text" id="title" name="title" maxlength="200" required value="<?= e($book->getTitle()) ?>">

    <label for="authorId">Autor</label>
    <select id="authorId" name="authorId" required>
        <option value="">-- vyber autora --</option>
        <?php foreach ($authors as $author) { ?>
            <option value="<?= $author->getId() ?>"<?= $author->getId() === $book->getAuthorId() ? ' selected' : '' ?>>
                <?= e($author->getName()) ?>
            </option>
        <?php } ?>
    </select>

    <label for="year">Rok vydania</label>
    <input type="number" id="year" name="year" min="1" max="<?= date('Y') ?>" required value="<?= $book->getYear() ?>">

    <label for="pages">Počet strán</label>
    <input type="number" id="pages" name="pages" min="1" max="20000" required value="<?= $book->getPages() ?>">

    <label for="description">Popis</label>
    <textarea id="description" name="description" rows="5" maxlength="5000"><?= e($book->getDescription()) ?></textarea>

    <fieldset class="genre-box">
        <legend>Žánre</legend>
        <?php foreach ($genres as $genre) { ?>
            <label class="genre-option">
                <input type="checkbox" name="genres[]" value="<?= $genre->getId() ?>"<?= in_array($genre->getId(), $selectedGenreIds, true) ? ' checked' : '' ?>>
                <?= e($genre->getName()) ?>
            </label>
        <?php } ?>
    </fieldset>

    <label for="cover">Obálka (JPG, PNG alebo WebP, najviac 2 MB)</label>
    <?php if ($book->getCoverPath()) { ?>
        <img class="book-cover" src="<?= $link->asset('uploads/' . $book->getCoverPath()) ?>" alt="Aktuálna obálka">
        <small>Nahratím nového súboru sa obálka nahradí.</small>
    <?php } ?>
    <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp">
    <div class="errors" id="cover-error" hidden></div>

    <div class="form-buttons">
        <button type="submit" class="btn">Uložiť</button>
        <a href="<?= $link->url('book.index') ?>" class="btn">Späť</a>
    </div>
</form>