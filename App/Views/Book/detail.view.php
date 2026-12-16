<?php

/** @var \App\Models\Book $book */
/** @var \App\Models\Author|null $author */
/** @var \App\Models\Genre[] $genres */
/** @var bool $canManage */
/** @var bool $loggedIn */
/** @var \App\Models\DiaryEntry|null $diaryEntry */
/** @var \Framework\Support\LinkGenerator $link */

$statusLabels = ['want' => 'Chcem čítať', 'reading' => 'Čítam', 'read' => 'Prečítané'];
?>
<h1><?= e($book->getTitle()) ?></h1>

<div class="detail-actions">
    <a href="<?= $link->url('book.index') ?>" class="btn">Späť na katalóg</a>

    <?php if (!$loggedIn) { ?>
        <a href="<?= $link->url('auth.login') ?>" class="btn">Prihlás sa a pridaj do denníka</a>
    <?php } elseif ($diaryEntry === null) { ?>
        <form method="post" action="<?= $link->url('diary.add') ?>">
            <input type="hidden" name="bookId" value="<?= $book->getId() ?>">
            <button type="submit" class="btn">Pridať do denníka</button>
        </form>
    <?php } else { ?>
        <span class="in-diary">V tvojom denníku: <strong><?= e($statusLabels[$diaryEntry->getStatus()] ?? '') ?></strong>
            (<a href="<?= $link->url('diary.index', ['status' => $diaryEntry->getStatus()]) ?>">otvoriť denník</a>)</span>
    <?php } ?>

    <?php if ($canManage) { ?>
        <a href="<?= $link->url('book.edit', ['id' => $book->getId()]) ?>" class="btn">Upraviť</a>
    <?php } ?>
</div>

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