<?php

/** @var \App\Models\Book[] $books */
/** @var array $authors */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

// Pohľad katalógu kníh. Zobrazuje ho CatalogController::index(), knihy sa načítavajú z databázy.

$colors = ['oranzova', 'tyrkysova', 'modra', 'cervena', 'zelena', 'fialova'];
?>

<section class="hladanie">
    <h1>Nájdi si ďalšiu knihu</h1>
    <?php if ($user->isLoggedIn() && $user->isAdmin()) { ?>
        <a class="btn btn-pridat" href="<?= $link->url('catalog.create') ?>">Pridať knihu</a>
    <?php } ?>
    <form id="filter-form">
        <input type="search" name="text" placeholder="Názov knihy alebo autor" aria-label="Hľadať knihu">
        <select name="genre" aria-label="Žáner">
            <option value="">Všetky žánre</option>
        </select>
        <select name="availability" aria-label="Dostupnosť">
            <option value="">Dostupné aj požičané</option>
            <option value="available">Len dostupné</option>
            <option value="borrowed">Len požičané</option>
        </select>
        <select name="sort" aria-label="Zoradiť">
            <option value="title">Podľa názvu</option>
            <option value="author">Podľa autora</option>
            <option value="year-asc">Najstaršie vydanie</option>
            <option value="year-desc">Najnovšie vydanie</option>
        </select>
        <button type="reset">Zrušiť filtre</button>
    </form>
    <p id="book-counter"></p>
</section>

<?php if (count($books) == 0) { ?>
    <p class="prazdny">V katalógu zatiaľ nie sú žiadne knihy.</p>
<?php } ?>
<p class="prazdny" id="book-empty" hidden>Žiadna kniha nezodpovedá filtrom.</p>

<div class="zoznam" id="book-list">
    <?php foreach ($books as $i => $book) { ?>
        <article class="kniha"
                 data-title="<?= e($book->title) ?>"
                 data-author="<?= e($authors[$book->author_id] ?? '') ?>"
                 data-genre="<?= e($book->genre ?? '') ?>"
                 data-year="<?= e($book->year ?? 0) ?>"
                 data-available="<?= $book->available ? 1 : 0 ?>">
            <div class="obalka <?= $colors[$i % count($colors)] ?>">
                <h2><?= e($book->title) ?></h2>
                <p><?= e($authors[$book->author_id] ?? '–') ?></p>
            </div>
            <div class="info">
                <p>Rok vydania: <?= e($book->year ?? '–') ?></p>
                <p>Žáner: <?= e($book->genre ?? '–') ?></p>
                <p>Dostupnosť: <?= $book->available ? 'dostupná' : 'požičaná' ?></p>
                <?php if ($user->isLoggedIn() && $user->isAdmin()) { ?>
                    <div class="akcie">
                        <a class="btn" href="<?= $link->url('catalog.edit', ['id' => $book->id]) ?>">Upraviť</a>
                        <form method="post" action="<?= $link->url('catalog.delete') ?>"
                              data-confirm="Naozaj zmazať knihu <?= e($book->title) ?>?">
                            <input type="hidden" name="id" value="<?= e($book->id) ?>">
                            <button type="submit" class="btn btn-zmazat">Zmazať</button>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </article>
    <?php } ?>
</div>

<script src="<?= $link->asset('js/catalog.js') ?>"></script>
