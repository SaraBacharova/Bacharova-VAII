<?php

/** @var \App\Models\Book $book */
/** @var \App\Models\Author|null $author */
/** @var \App\Models\Genre[] $genres */
/** @var bool $canManage */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1><?= e($book->getTitle()) ?></h1>

<p>
    <a href="<?= $link->url('book.index') ?>" class="btn">Späť na katalóg</a>
    <?php if ($canManage) { ?>
        <a href="<?= $link->url('book.edit', ['id' => $book->getId()]) ?>" class="btn">Upraviť</a>
    <?php } ?>
</p>

<div class="book-detail">
    <p><strong>Autor:</strong> <?= $author !== null ? e($author->getName()) : '–' ?></p>
    <p><strong>Rok vydania:</strong> <?= $book->getYear() ?></p>
    <p><strong>Počet strán:</strong> <?= $book->getPages() ?></p>

    <p><strong>Žánre:</strong>
        <?php if (count($genres) === 0) { ?>
            –
        <?php } else { ?>
            <?= e(implode(', ', array_map(fn($genre) => $genre->getName(), $genres))) ?>
        <?php } ?>
    </p>

    <h2>Popis</h2>
    <p><?= e($book->getDescription()) ?></p>
</div>