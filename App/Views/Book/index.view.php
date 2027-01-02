<?php
// Vytvorené s pomocou AI

/** @var \App\Models\Book[] $books */
/** @var \App\Models\Author[] $authors */
/** @var array $filters */
/** @var bool $canManage */
/** @var \Framework\Support\LinkGenerator $link */
/** @var bool $loggedIn */
/** @var \App\Models\Genre[] $genres */
/** @var int $total */
/** @var int $page */
/** @var int $pages */
?>
<h1>Katalóg kníh</h1>

<p>
    <?php if ($canManage) { ?>
        <a href="<?= $link->url('book.add') ?>" class="btn">Pridať knihu</a>
        <a href="<?= $link->url('author.index') ?>" class="btn">Autori</a>
        <a href="<?= $link->url('genre.index') ?>" class="btn">Žánre</a>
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

    <select name="genreId" aria-label="Žáner">
        <option value="">Všetky žánre</option>
        <?php foreach ($genres as $genre) { ?>
            <option value="<?= $genre->getId() ?>"<?= $filters['genreId'] === $genre->getId() ? ' selected' : '' ?>>
                <?= e($genre->getName()) ?>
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

<p id="result-count">Nájdených kníh: <?= $total ?></p>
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
                        <form method="post" action="<?= $link->url('book.delete') ?>"
                              onsubmit="return confirm('Naozaj zmazať knihu?');">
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

<?php
// parametre filtra, ktoré sa majú zachovať v odkazoch na stránky
$pageQuery = array_filter([
        'q' => $filters['q'],
        'authorId' => $filters['authorId'] ?: null,
        'genreId' => $filters['genreId'] ?: null,
        'sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null,
], fn($value) => $value !== null && $value !== '');
?>
<nav id="pagination" class="pagination" aria-label="Stránkovanie"<?= $pages <= 1 ? ' hidden' : '' ?>>
    <?php if ($pages > 1) { ?>
        <?php if ($page > 1) { ?>
            <a href="<?= $link->url('book.index', $pageQuery + ['page' => $page - 1]) ?>" data-page="<?= $page - 1 ?>">« Predchádzajúca</a>
        <?php } ?>
        <?php for ($i = 1; $i <= $pages; $i++) { ?>
            <?php if ($i === $page) { ?>
                <span class="active"><?= $i ?></span>
            <?php } else { ?>
                <a href="<?= $link->url('book.index', $pageQuery + ['page' => $i]) ?>" data-page="<?= $i ?>"><?= $i ?></a>
            <?php } ?>
        <?php } ?>
        <?php if ($page < $pages) { ?>
            <a href="<?= $link->url('book.index', $pageQuery + ['page' => $page + 1]) ?>" data-page="<?= $page + 1 ?>">Ďalšia »</a>
        <?php } ?>
    <?php } ?>
</nav>