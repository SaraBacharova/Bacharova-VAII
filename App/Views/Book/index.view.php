<?php

/** @var \App\Models\Book[] $books */
/** @var \App\Models\Author[] $authors */
/** @var array $filters */
/** @var bool $canManage */
/** @var \Framework\Support\LinkGenerator $link */
/** @var bool $loggedIn */
?>
<h1>Katalóg kníh</h1>

<p>
    <?php if ($canManage) { ?>
        <a href="<?= $link->url('book.add') ?>" class="btn">Pridať knihu</a>
        <a href="<?= $link->url('author.index') ?>" class="btn">Autori</a>
    <?php } ?>

    <?php if ($loggedIn && !$canManage) { ?>
        <a href="<?= $link->url('suggestion.add') ?>" class="btn">Navrhnúť knihu</a>
    <?php } ?>
</p>



<form id="filter-form" class="filter-form" method="get" action="?"
      data-search-url="<?= $link->url('book.search') ?>"
      data-delete-url="<?= $canManage ? $link->url('book.delete') : '' ?>">
    <input type="hidden" name="c" value="book">
    <input type="search" name="q" placeholder="Názov alebo autor" aria-label="Hľadať knihu"
           value="<?= e($filters['q']) ?>">

    <select name="authorId" aria-label="Autor">
        <option value="">Všetci autori</option>
        <?php foreach ($authors as $author) { ?>
            <option value="<?= $author->getId() ?>"<?= $filters['authorId'] === $author->getId() ? ' selected' : '' ?>>
                <?= e($author->getName()) ?>
            </option>
        <?php } ?>
    </select>

    <select name="sort" aria-label="Triedenie">
        <option value="newest"<?= $filters['sort'] === 'newest' ? ' selected' : '' ?>>Najnovšie pridané</option>
        <option value="title"<?= $filters['sort'] === 'title' ? ' selected' : '' ?>>Názov A–Z</option>
        <option value="year"<?= $filters['sort'] === 'year' ? ' selected' : '' ?>>Rok vydania (od najnovších)</option>
        <option value="pages"<?= $filters['sort'] === 'pages' ? ' selected' : '' ?>>Počet strán (od najdlhších)</option>
    </select>

    <button type="submit" class="btn">Filtrovať</button>
    <button type="button" id="filter-clear" class="btn">Zrušiť filter</button>
</form>

<p id="result-count">Nájdených kníh: <?= count($books) ?></p>
<p id="empty-message"<?= count($books) > 0 ? ' hidden' : '' ?>>Žiadne knihy nezodpovedajú filtru.</p>

<div class="table-wrap">
    <table>
        <thead>
        <tr>
            <th>Názov</th>
            <th>Autor</th>
            <th>Rok</th>
            <th>Strán</th>
            <th>Popis</th>
            <?php if ($canManage) { ?> <th>Akcie</th> <?php } ?>
        </tr>
        </thead>
        <tbody id="book-list">
        <?php foreach ($books as $book) { ?>
            <tr>
                <td><a href="<?= $link->url('book.detail', ['id' => $book->getId()]) ?>" class="book-link"><?= e($book->getTitle()) ?></a></td>
                <td><?= e($book->getAuthor()?->getName()) ?></td>
                <td><?= $book->getYear() ?></td>
                <td><?= $book->getPages() ?></td>
                <td><?= e($book->getDescription()) ?></td>
                <?php if ($canManage) { ?>
                    <td class="actions">
                        <a href="<?= $link->url('book.edit', ['id' => $book->getId()]) ?>" class="btn">Upraviť</a>
                        <form method="post" action="<?= $link->url('book.delete') ?>">
                            <input type="hidden" name="id" value="<?= $book->getId() ?>">
                            <button type="submit" class="btn">Zmazať</button>
                        </form>
                    </td>
                <?php } ?>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>