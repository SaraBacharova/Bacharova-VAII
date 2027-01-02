<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Book[] $newest */
/** @var \App\Models\Book[] $topRated */
/** @var \Framework\Support\LinkGenerator $link */

$sections = ['Najnovšie knihy' => $newest, 'Najlepšie hodnotené' => $topRated];
?>
    <h1>Vitajte v čitateľskom denníku!</h1>
    <p>Veďte si prehľad o knihách, ktoré ste čítali alebo si chcete prečítať.</p>

<?php foreach ($sections as $heading => $books) { ?>
    <h2><?= $heading ?></h2>
    <?php if (count($books) === 0) { ?>
        <p>Zatiaľ tu nič nie je.</p>
    <?php } ?>
    <div class="home-grid">
        <?php foreach ($books as $book) {
            $stats = $book->getRatingStats();
            ?>
            <a class="home-card" href="<?= $link->url('book.detail', ['id' => $book->getId()]) ?>">
                <?php if ($book->getCoverPath()) { ?>
                    <img src="<?= $link->asset('uploads/' . $book->getCoverPath()) ?>" alt="">
                <?php } else { ?>
                    <div class="home-no-cover">Bez obálky</div>
                <?php } ?>
                <strong><?= e($book->getTitle()) ?></strong>
                <span><?= e($book->getAuthor()?->getName() ?? '') ?></span>
                <?php if ($stats['average'] !== null) { ?>
                    <span>★ <?= number_format($stats['average'], 1, ',', '') ?> (<?= $stats['count'] ?>)</span>
                <?php } ?>
            </a>
        <?php } ?>
    </div>
<?php } ?>