<?php

/** @var \App\Models\Book[] $books */
/** @var \Framework\Support\LinkGenerator $link */

// Pohľad katalógu kníh. Zobrazuje ho CatalogController::index(), knihy sa načítavajú z databázy.

// Farby obálok sa striedajú podľa poradia knihy.
$colors = ['oranzova', 'tyrkysova', 'modra', 'cervena', 'zelena', 'fialova'];
?>

<section class="hladanie">
    <h1>Nájdi si ďalšiu knihu</h1>
    <a class="btn btn-pridat" href="<?= $link->url('catalog.create') ?>">Pridať knihu</a>
    <form>
        <input type="search" placeholder="Názov knihy, autor, ISBN" aria-label="Hľadať knihu">
        <button type="submit">Hľadať</button>
        <select aria-label="Kategória">
            <option>Kategórie</option>
            <option>Román</option>
            <option>Sci-fi</option>
            <option>Dráma</option>
            <option>Fantasy</option>
        </select>
    </form>
</section>

<?php if (count($books) == 0) { ?>
    <p class="prazdny">V katalógu zatiaľ nie sú žiadne knihy.</p>
<?php } ?>

<div class="zoznam">
    <?php foreach ($books as $i => $book) { ?>
        <article class="kniha">
            <div class="obalka <?= $colors[$i % count($colors)] ?>">
                <h2><?= e($book->title) ?></h2>
                <p><?= e($book->author) ?></p>
            </div>
            <div class="info">
                <p>Rok vydania: <?= e($book->year ?? '–') ?></p>
                <p>Žáner: <?= e($book->genre ?? '–') ?></p>
                <p>Dostupnosť: <?= $book->available ? 'dostupná' : 'požičaná' ?></p>
                <div class="akcie">
                    <a class="btn" href="<?= $link->url('catalog.edit', ['id' => $book->id]) ?>">Upraviť</a>
                    <form method="post" action="<?= $link->url('catalog.delete') ?>">
                        <input type="hidden" name="id" value="<?= e($book->id) ?>">
                        <button type="submit" class="btn btn-zmazat">Zmazať</button>
                    </form>
                </div>
            </div>
        </article>
    <?php } ?>
</div>
