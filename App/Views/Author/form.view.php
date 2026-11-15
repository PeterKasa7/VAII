<?php

/** @var \App\Models\Author $author */
/** @var string $heading */
/** @var string $formUrl */
/** @var \Framework\Support\LinkGenerator $link */

// Spoločný formulár pre pridanie aj úpravu autora.
?>

<section class="formular">
    <h1><?= e($heading) ?></h1>

    <form method="post" action="<?= $formUrl ?>">
        <label for="name">Meno</label>
        <input type="text" id="name" name="name" maxlength="100" required value="<?= e($author->name) ?>">

        <label for="country">Krajina</label>
        <input type="text" id="country" name="country" maxlength="60" value="<?= e($author->country) ?>">

        <label for="born">Rok narodenia</label>
        <input type="number" id="born" name="born" min="0" max="2100" value="<?= e($author->born) ?>">

        <div class="akcie">
            <button type="submit" class="btn btn-pridat">Uložiť</button>
            <a class="btn" href="<?= $link->url('author.index') ?>">Zrušiť</a>
        </div>
    </form>
</section>
