<?php
// Vytvorené s pomocou AI

/** @var \App\Models\User $profile */
/** @var array $errors */
/** @var ?string $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="profile">
    <h1>Môj profil</h1>

    <?php if (count($errors) > 0) { ?>
        <div class="errors">
            <?php foreach ($errors as $error) { ?>
                <p><?= e($error) ?></p>
            <?php } ?>
        </div>
    <?php } ?>
    <?php if ($message !== null) { ?>
        <p><strong><?= e($message) ?></strong></p>
    <?php } ?>

    <section class="profile-card profile-head">
        <?php if ($profile->getAvatarPath()) { ?>
            <img class="avatar" src="<?= $link->asset('uploads/' . $profile->getAvatarPath()) ?>" alt="Môj avatar">
        <?php } else { ?>
            <div class="avatar"><?= e(mb_strtoupper(mb_substr($profile->getName(), 0, 1))) ?></div>
        <?php } ?>
        <div>
            <strong><?= e($profile->getName()) ?></strong><br>
            <?= e($profile->getEmail()) ?>
        </div>
    </section>

    <section class="profile-card">
        <h2>Meno</h2>
        <form method="post" action="<?= $link->url('profile.saveName') ?>" class="book-form">
            <input type="text" name="name" aria-label="Meno" maxlength="100" required value="<?= e($profile->getName()) ?>">
            <button type="submit" class="btn">Uložiť meno</button>
        </form>
    </section>

    <section class="profile-card">
        <h2>Avatar</h2>
        <form method="post" action="<?= $link->url('profile.saveAvatar') ?>" class="book-form" enctype="multipart/form-data">
            <input type="file" name="avatar" aria-label="Avatar" accept="image/jpeg,image/png,image/webp" required>
            <button type="submit" class="btn">Nahrať avatar</button>
        </form>
    </section>

    <section class="profile-card">
        <h2>Zmena hesla</h2>
        <form method="post" action="<?= $link->url('profile.changePassword') ?>" class="book-form">
            <label for="currentPassword">Súčasné heslo</label>
            <input type="password" id="currentPassword" name="currentPassword" required>
            <label for="newPassword">Nové heslo</label>
            <input type="password" id="newPassword" name="newPassword" minlength="8" required>
            <label for="repeatPassword">Nové heslo znova</label>
            <input type="password" id="repeatPassword" name="repeatPassword" minlength="8" required>
            <button type="submit" class="btn">Zmeniť heslo</button>
        </form>
    </section>
</div>