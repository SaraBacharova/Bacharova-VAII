<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Book $book */
/** @var \App\Models\Author|null $author */
/** @var \App\Models\Genre[] $genres */
/** @var bool $canManage */
/** @var bool $loggedIn */
/** @var \App\Models\DiaryEntry|null $diaryEntry */
/** @var \Framework\Support\LinkGenerator $link */
/** @var float|null $ratingAverage */
/** @var int $ratingCount */
/** @var \App\Models\Comment[] $comments */
/** @var int|null $currentUserId */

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
    <?php if ($book->getCoverPath()) { ?>
        <img class="book-cover" src="<?= $link->asset('uploads/' . $book->getCoverPath()) ?>" alt="Obálka knihy <?= e($book->getTitle()) ?>">
    <?php } ?>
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

    <p><strong>Priemerné hodnotenie:</strong>
        <?php if ($ratingAverage === null) { ?>
            zatiaľ bez hodnotenia
        <?php } else { ?>
            ★ <?= number_format($ratingAverage, 1, ',', '') ?> / 5 (počet hodnotení: <?= $ratingCount ?>)
        <?php } ?>
    </p>

    <h2>Popis</h2>
    <p><?= e($book->getDescription()) ?></p>
</div>

<section class="comments"
         data-book-id="<?= $book->getId() ?>"
         data-add-url="<?= $link->url('comment.add') ?>"
         data-delete-url="<?= $link->url('comment.delete') ?>"
         data-update-url="<?= $link->url('comment.update') ?>">
    <h2>Komentáre (<span class="comment-count"><?= count($comments) ?></span>)</h2>

    <?php if ($loggedIn) { ?>
        <form class="comment-form">
            <textarea name="text" rows="3" maxlength="1000" placeholder="Napíš komentár..." aria-label="Komentár"></textarea>
            <div class="errors comment-error" hidden></div>
            <button type="submit" class="btn">Pridať komentár</button>
        </form>
    <?php } else { ?>
        <p><a href="<?= $link->url('auth.login') ?>">Prihlás sa</a>, aby si mohol(a) pridať komentár.</p>
    <?php } ?>

    <p class="no-comments"<?= count($comments) > 0 ? ' hidden' : '' ?>>Zatiaľ tu nie sú žiadne komentáre.</p>

    <div class="comment-list">
        <?php foreach ($comments as $comment) {
            $commentAuthor = $comment->getAuthor();
            $canDelete = $canManage || (int)$comment->getUserId() === (int)$currentUserId;
            ?>
            <article class="comment" data-comment-id="<?= $comment->getId() ?>">
                <p class="comment-meta">
                    <strong><?= $commentAuthor !== null ? e($commentAuthor->getName()) : 'Neznámy používateľ' ?></strong>
                    · <?= e(date('d.m.Y H:i', strtotime($comment->getCreatedAt()))) ?>
                </p>
                <p class="comment-text"><?= e($comment->getText()) ?></p>
                <?php if ((int)$comment->getUserId() === (int)$currentUserId) { ?>
                    <button type="button" class="btn comment-edit">Upraviť</button>
                <?php } ?>
                <?php if ($canDelete) { ?>
                    <button type="button" class="btn comment-delete">Zmazať</button>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
</section>