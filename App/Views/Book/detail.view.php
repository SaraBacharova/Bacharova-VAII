<?php

/** @var \App\Models\Book $book */
/** @var \App\Models\Author|null $author */
/** @var \App\Models\Genre[] $genres */
/** @var bool $canManage */
/** @var \Framework\Support\LinkGenerator $link */
/** @var bool $loggedIn */
/** @var \App\Models\DiaryEntry|null $diaryEntry */
?>
<h1><?= e($book->getTitle()) ?></h1>

<p>
    <a href="<?= $link->url('book.index') ?>" class="btn">Späť na katalóg</a>
    <?php if ($canManage) { ?>
        <a href="<?= $link->url('book.edit', ['id' => $book->getId()]) ?>" class="btn">Upraviť</a>
    <?php } ?>
</p>

<?php
$statusLabels = ['want' => 'Chcem čítať', 'reading' => 'Čítam', 'read' => 'Prečítané'];
?>
<?php if (!$loggedIn) { ?>
    <p><a href="<?= $link->url('auth.login') ?>">Prihlás sa</a>, aby si si mohol(a) pridať knihu do denníka.</p>
<?php } elseif ($diaryEntry === null) { ?>
    <form method="post" action="<?= $link->url('diary.add') ?>">
        <input type="hidden" name="bookId" value="<?= $book->getId() ?>">
        <button type="submit" class="btn">Pridať do denníka</button>
    </form>
<?php } else { ?>
    <p>V tvojom denníku: <strong><?= e($statusLabels[$diaryEntry->getStatus()] ?? '') ?></strong>
        (<a href="<?= $link->url('diary.index', ['status' => $diaryEntry->getStatus()]) ?>">otvoriť denník</a>)</p>
<?php } ?>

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