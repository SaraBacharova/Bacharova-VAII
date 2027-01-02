<?php
// Vytvorené s pomocou AI

/** @var array $rows */
/** @var \Framework\Support\LinkGenerator $link */
?>
    <h1>Návrhy kníh na schválenie</h1>

    <p><a href="<?= $link->url('book.index') ?>" class="btn">Späť na katalóg</a></p>

<?php if (count($rows) === 0) { ?>
    <p>Momentálne nečakajú žiadne návrhy.</p>
<?php } else { ?>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Obálka</th>
                <th>Názov</th>
                <th>Autor</th>
                <th>Žánre</th>
                <th>Rok</th>
                <th>Strán</th>
                <th>Popis</th>
                <th>Navrhol</th>
                <th>Akcie</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row) {
                $book = $row['book'];
                $author = $row['author'];
                $submitter = $row['submitter'];
                ?>
                <tr>
                    <td>
                        <?php if ($book->getCoverPath()) { ?>
                            <img class="cover-thumb" src="<?= $link->asset('uploads/' . $book->getCoverPath()) ?>" alt="">
                        <?php } ?>
                    </td>
                    <td><?= e($book->getTitle()) ?></td>
                    <td>
                        <?php if ($author !== null) { ?>
                            <?= e($author->getName()) ?>
                        <?php } else { ?>
                            <?= e($book->getSuggestedAuthor() ?? '') ?> <em>(nový autor/ka)</em>
                        <?php } ?>
                    </td>
                    <td><?= e(implode(', ', array_map(fn($genre) => $genre->getName(), $book->getGenres()))) ?></td>
                    <td><?= $book->getYear() ?></td>
                    <td><?= $book->getPages() ?></td>
                    <td><?= e($book->getDescription()) ?></td>
                    <td><?= $submitter !== null ? e($submitter->getName()) : '–' ?></td>
                    <td class="actions">
                        <form method="post" action="<?= $link->url('suggestion.approve') ?>">
                            <input type="hidden" name="id" value="<?= $book->getId() ?>">
                            <button type="submit" class="btn">Schváliť</button>
                        </form>
                        <form method="post" action="<?= $link->url('suggestion.reject') ?>"
                              onsubmit="return confirm('Naozaj chceš zamietnuť tento návrh? Kniha sa zmaže.');">
                            <input type="hidden" name="id" value="<?= $book->getId() ?>">
                            <button type="submit" class="btn">Zamietnuť</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>