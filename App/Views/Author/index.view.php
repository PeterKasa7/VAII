<?php

/** @var \App\Models\Author[] $authors */
/** @var array $counts */
/** @var mixed $error */
/** @var \Framework\Support\LinkGenerator $link */

// Zoznam autorov. Zobrazuje ho AuthorController::index().
?>

<section class="hladanie">
    <h1>Autori</h1>
    <a class="btn btn-pridat" href="<?= $link->url('author.create') ?>">Pridať autora</a>
    <?php if ($error) { ?>
        <p>Autora s knihami nemožno zmazať. Najprv zmažte alebo presuňte jeho knihy.</p>
    <?php } ?>
</section>

<?php if (count($authors) == 0) { ?>
    <p class="prazdny">Zatiaľ nie sú žiadni autori.</p>
<?php } ?>

<div class="zoznam">
    <?php foreach ($authors as $author) { ?>
        <article class="kniha">
            <div class="info">
                <h2><?= e($author->name) ?></h2>
                <p>Krajina: <?= e($author->country ?? '–') ?></p>
                <p>Rok narodenia: <?= e($author->born ?? '–') ?></p>
                <p>Počet kníh: <?= e($counts[$author->id]) ?></p>
                <div class="akcie">
                    <a class="btn" href="<?= $link->url('author.detail', ['id' => $author->id]) ?>">Knihy</a>
                    <a class="btn" href="<?= $link->url('author.edit', ['id' => $author->id]) ?>">Upraviť</a>
                    <form method="post" action="<?= $link->url('author.delete') ?>">
                        <input type="hidden" name="id" value="<?= e($author->id) ?>">
                        <button type="submit" class="btn btn-zmazat">Zmazať</button>
                    </form>
                </div>
            </div>
        </article>
    <?php } ?>
</div>
