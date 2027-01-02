<?php
// Vytvorené s pomocou AI

/** @var int $total */
/** @var array $byYear */
/** @var array $byGenre */
/** @var \Framework\Support\LinkGenerator $link */
?>
    <h1>Štatistika čítania</h1>

    <p>Počet prečítaných kníh: <strong><?= $total ?></strong></p>

<?php if ($total === 0) { ?>
    <p>Zatiaľ nemáš žiadnu prečítanú knihu. Označ ju v <a href="<?= $link->url('diary.index') ?>">denníku</a>.</p>
<?php } else { ?>
    <h2>Podľa rokov</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Rok</th><th>Počet kníh</th></tr>
            <?php foreach ($byYear as $row) { ?>
                <tr>
                    <td><?= e((string)($row['label'] ?? 'Neznámy')) ?></td>
                    <td><?= (int)$row['cnt'] ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <h2>Podľa žánrov</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Žáner</th><th>Počet kníh</th></tr>
            <?php foreach ($byGenre as $row) { ?>
                <tr>
                    <td><?= e($row['label'] ?? 'Bez žánru') ?></td>
                    <td><?= (int)$row['cnt'] ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
<?php } ?>