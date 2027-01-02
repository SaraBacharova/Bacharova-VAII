<?php
// Vytvorené s pomocou AI

/** @var \App\Models\User[] $users */
/** @var array $roles */
/** @var int $userCount */
/** @var int $bookCount */
/** @var int $commentCount */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
?>

<h1>Administrácia</h1>

<p>Používatelia: <strong><?= $userCount ?></strong> |
    Knihy: <strong><?= $bookCount ?></strong> |
    Komentáre: <strong><?= $commentCount ?></strong></p>

<div class="table-wrap">
    <table>
        <tr><th>Meno</th><th>E-mail</th><th>Rola</th><th>Akcie</th></tr>
        <?php foreach ($users as $row) {
            $isMe = $row->getId() === $user->getIdentity()->getId();
            ?>
            <tr>
                <td><?= e($row->getName()) ?></td>
                <td><?= e($row->getEmail()) ?></td>
                <td>
                    <?php if ($isMe) { ?>
                        <?= e($roles[$row->getRole()]) ?>
                    <?php } else { ?>
                        <form method="post" action="<?= $link->url('admin.setRole') ?>">
                            <input type="hidden" name="id" value="<?= $row->getId() ?>">
                            <select name="role" aria-label="Rola">
                                <?php foreach ($roles as $key => $label) { ?>
                                    <option value="<?= $key ?>"<?= $key === $row->getRole() ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php } ?>
                            </select>
                            <button type="submit" class="btn">Uložiť</button>
                        </form>
                    <?php } ?>
                </td>
                <td class="actions">
                    <?php if (!$isMe) { ?>
                        <form method="post" action="<?= $link->url('admin.delete') ?>"
                              onsubmit="return confirm('Naozaj zmazať používateľa?');">
                            <input type="hidden" name="id" value="<?= $row->getId() ?>">
                            <button type="submit" class="btn">Zmazať</button>
                        </form>
                    <?php } ?>
                    <form method="post" action="<?= $link->url('admin.toggleBlock') ?>">
                        <input type="hidden" name="id" value="<?= $row->getId() ?>">
                        <button type="submit" class="btn"><?= $row->getIsBlocked() ? 'Odblokovať' : 'Zablokovať' ?></button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>