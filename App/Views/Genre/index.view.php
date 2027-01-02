<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Genre[] $genres */
/** @var array $bookCounts */
/** @var \Framework\Support\LinkGenerator $link */
?>
    <h1>Žánre</h1>

    <p>
        <a href="<?= $link->url('genre.add') ?>" class="btn">Pridať žáner</a>
        <a href="<?= $link->url('book.index') ?>" class="btn">Späť na katalóg</a>
    </p>

<?php if (count($genres) === 0) { ?>
    <p>Zatiaľ nie sú pridané žiadne žánre.</p>
<?php } else { ?>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Názov</th>
                <th>Počet kníh</th>
                <th>Akcie</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($genres as $genre) {
                $count = $bookCounts[$genre->getId()] ?? 0;
                ?>
                <tr>
                    <td><?= e($genre->getName()) ?></td>
                    <td><?= $count ?></td>
                    <td class="actions">
                        <a href="<?= $link->url('genre.edit', ['id' => $genre->getId()]) ?>" class="btn">Upraviť</a>
                        <form method="post" action="<?= $link->url('genre.delete') ?>"
                              onsubmit="return confirm('Žáner sa odstráni zo všetkých kníh (počet: <?= $count ?>). Naozaj ho zmazať?');">
                            <input type="hidden" name="id" value="<?= $genre->getId() ?>">
                            <button type="submit" class="btn">Zmazať</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>