<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Author[] $authors */
/** @var array $bookCounts */
/** @var string|null $error */
/** @var \Framework\Support\LinkGenerator $link */
?>
    <h1>Autori</h1>

    <p>
        <a href="<?= $link->url('author.add') ?>" class="btn">Pridať autora</a>
        <a href="<?= $link->url('book.index') ?>" class="btn">Späť na katalóg</a>
    </p>

<?php if ($error !== null) { ?>
    <div class="errors">
        <p><?= e($error) ?></p>
    </div>
<?php } ?>

<?php if (count($authors) === 0) { ?>
    <p>Zatiaľ nie sú pridaní žiadni autori.</p>
<?php } else { ?>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Meno</th>
                <th>Biografia</th>
                <th>Počet kníh</th>
                <th>Akcie</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($authors as $author) { ?>
                <tr>
                    <td><?= e($author->getName()) ?></td>
                    <td><?= e($author->getBio()) ?></td>
                    <td><?= $bookCounts[$author->getId()] ?></td>
                    <td class="actions">
                        <a href="<?= $link->url('author.edit', ['id' => $author->getId()]) ?>" class="btn">Upraviť</a>
                        <form method="post" action="<?= $link->url('author.delete') ?>"
                              onsubmit="return confirm('Naozaj zmazať autora?');">
                            <input type="hidden" name="id" value="<?= $author->getId() ?>">
                            <button type="submit" class="btn">Zmazať</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>