<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Book[] $books */
/** @var \Framework\Support\LinkGenerator $link */
?>
    <h1>Moje návrhy kníh</h1>

    <p>
        <a href="<?= $link->url('suggestion.add') ?>" class="btn">Navrhnúť knihu</a>
        <a href="<?= $link->url('book.index') ?>" class="btn">Späť na katalóg</a>
    </p>

<?php if (count($books) === 0) { ?>
    <p>Zatiaľ si nenavrhla žiadnu knihu.</p>
<?php } else { ?>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Názov</th>
                <th>Autor</th>
                <th>Stav</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($books as $book) { ?>
                <tr>
                    <?php if ($book->getStatus() === 'approved') { ?>
                        <td><a href="<?= $link->url('book.detail', ['id' => $book->getId()]) ?>" class="book-link"><?= e($book->getTitle()) ?></a></td>
                        <td><?= e($book->getAuthor()?->getName() ?? $book->getSuggestedAuthor() ?? '') ?></td>
                        <td>Schválená</td>
                    <?php } else { ?>
                        <td><?= e($book->getTitle()) ?></td>
                        <td><?= e($book->getAuthor()?->getName() ?? $book->getSuggestedAuthor() ?? '') ?></td>
                        <td>Čaká na schválenie</td>
                    <?php } ?>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>