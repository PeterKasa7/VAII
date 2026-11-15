<?php

/** @var \App\Models\Book $book */
/** @var \App\Models\Author[] $authors */
/** @var string $heading */
/** @var string $formUrl */
/** @var \Framework\Support\LinkGenerator $link */


?>

<section class="formular">
    <h1><?= e($heading) ?></h1>

    <form method="post" action="<?= $formUrl ?>">
        <label for="title">Názov</label>
        <input type="text" id="title" name="title" maxlength="150" required value="<?= e($book->title) ?>">

        <label for="author_id">Autor</label>
        <select id="author_id" name="author_id" required>
            <option value="">-- vyberte autora --</option>
            <?php foreach ($authors as $author) { ?>
                <option value="<?= e($author->id) ?>" <?= $author->id == $book->author_id ? 'selected' : '' ?>><?= e($author->name) ?></option>
            <?php } ?>
        </select>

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
