<?php
// Vytvorené s pomocou AI

/** @var array $rows */
/** @var array $statuses */
/** @var string $currentStatus */
/** @var \Framework\Support\LinkGenerator $link */
?>
    <h1>Môj denník</h1>

    <nav class="tabs" aria-label="Zoznamy denníka">
        <?php foreach ($statuses as $key => $label) { ?>
            <a href="<?= $link->url('diary.index', ['status' => $key]) ?>"
               class="<?= $key === $currentStatus ? 'active' : '' ?>"><?= e($label) ?></a>
        <?php } ?>
    </nav>

<?php if (count($rows) === 0) { ?>
    <p>V tomto zozname zatiaľ nie sú žiadne knihy. Pridaj si ich z <a href="<?= $link->url('book.index') ?>">katalógu</a>.</p>
<?php } else { ?>
    <section class="book-list"
             data-status-url="<?= $link->url('diary.setStatus') ?>"
             data-rating-url="<?= $link->url('diary.setRating') ?>"
             data-note-url="<?= $link->url('diary.saveNote') ?>"
             data-remove-url="<?= $link->url('diary.remove') ?>">
        <?php foreach ($rows as $row) {
            $entry = $row['entry'];
            $book = $row['book'];
            $author = $row['author'];
            $rating = $entry->getRating() ?? 0;
            ?>
            <article class="book" data-entry-id="<?= $entry->getId() ?>">
                <div class="cover">
                    <?php if ($book->getCoverPath()) { ?>
                        <img src="<?= $link->asset('uploads/' . $book->getCoverPath()) ?>" alt="">
                    <?php } else { ?>
                        Obálka
                    <?php } ?>
                </div>

                <div class="book-info">
                    <h2>
                        <a href="<?= $link->url('book.detail', ['id' => $book->getId()]) ?>" class="book-link"><?= e($book->getTitle()) ?></a>
                    </h2>
                    <p><?= $author !== null ? e($author->getName()) : '' ?></p>
                </div>

                <select aria-label="Stav knihy">
                    <?php foreach ($statuses as $key => $label) { ?>
                        <option value="<?= $key ?>"<?= $key === $entry->getStatus() ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php } ?>
                </select>

                <p class="rating" data-rating="<?= $rating ?>" aria-label="Hodnotenie <?= $rating ?> z 5">
                    <?php for ($i = 1; $i <= 5; $i++) { ?>
                        <span class="star" role="button" tabindex="0" data-value="<?= $i ?>"><?= $i <= $rating ? '★' : '☆' ?></span>
                    <?php } ?>
                </p>

                <textarea maxlength="2000" placeholder="Súkromná poznámka..." aria-label="Súkromná poznámka"><?= e($entry->getPrivateNote() ?? '') ?></textarea>

                <button type="button" class="btn remove-entry">Odstrániť</button>
            </article>
        <?php } ?>
    </section>
<?php } ?>