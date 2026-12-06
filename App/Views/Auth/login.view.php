<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */

// Prihlasovací formulár. Zobrazuje ho AuthController::login().
?>

<section class="formular">
    <h1>Prihlásenie</h1>

    <?php if ($message) { ?>
        <p class="chyba"><?= e($message) ?></p>
    <?php } ?>

    <form method="post" action="<?= $link->url('auth.login') ?>">
        <label for="username">Meno</label>
        <input type="text" id="username" name="username" required autofocus>

        <label for="password">Heslo</label>
        <input type="password" id="password" name="password" required>

        <div class="akcie">
            <button type="submit" class="btn btn-pridat">Prihlásiť sa</button>
            <a class="btn" href="<?= $link->url('auth.register') ?>">Registrácia</a>
        </div>
    </form>
</section>
