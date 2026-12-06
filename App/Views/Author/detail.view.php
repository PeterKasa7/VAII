<?php

/** @var \App\Models\Author $author */
/** @var \App\Models\Book[] $books */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

// Detail autora a zoznam jeho kníh. Zobrazuje ho AuthorController::detail().
?>

<section class="hladanie">
    <h1><?= e($author->name) ?></h1>
    <p>Krajina: <?= e($author->country ?? '–') ?>, rok narodenia: <?= e($author->born ?? '–') ?></p>
    <a class="btn" href="<?= $link->url('author.index') ?>">Späť na autorov</a>
</section>

<?php if (count($books) == 0) { ?>
    <p class="prazdny">Tento autor zatiaľ nemá žiadne knihy.</p>
<?php } ?>

<div class="zoznam">
    <?php foreach ($books as $book) { ?>
        <article class="kniha">
            <div class="info">
                <h2><?= e($book->title) ?></h2>
                <p>Rok vydania: <?= e($book->year ?? '–') ?></p>
                <p>Žáner: <?= e($book->genre ?? '–') ?></p>
                <?php if ($user->isLoggedIn() && $user->isAdmin()) { ?>
                <div class="akcie">
                    <a class="btn" href="<?= $link->url('catalog.edit', ['id' => $book->id]) ?>">Upraviť knihu</a>
                </div>
                <?php } ?>
            </div>
        </article>
    <?php } ?>
</div>
