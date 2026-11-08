<?php

/** @var \App\Models\Book $book */
/** @var string $heading */
/** @var string $formUrl */
/** @var \Framework\Support\LinkGenerator $link */


?>

<section class="formular">
    <h1><?= e($heading) ?></h1>

    <form method="post" action="<?= $formUrl ?>">
        <label for="title">Názov</label>
        <input type="text" id="title" name="title" maxlength="150" required value="<?= e($book->title) ?>">

        <label for="author">Autor</label>
        <input type="text" id="author" name="author" maxlength="100" required value="<?= e($book->author) ?>">

        <label for="genre">Žáner</label>
        <input type="text" id="genre" name="genre" maxlength="50" value="<?= e($book->genre) ?>">

        <label for="year">Rok vydania</label>
        <input type="number" id="year" name="year" min="1000" max="2100" value="<?= e($book->year) ?>">

        <div class="riadok-checkbox">
            <input type="checkbox" id="available" name="available" value="1" <?= $book->available ? 'checked' : '' ?>>
            <label for="available">Kniha je dostupná</label>
        </div>

        <div class="akcie">
            <button type="submit" class="btn btn-pridat">Uložiť</button>
            <a class="btn" href="<?= $link->url('catalog.index') ?>">Zrušiť</a>
        </div>
    </form>
</section>
