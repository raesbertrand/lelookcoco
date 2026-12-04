<?php
declare(strict_types=1);

require_once __DIR__ . '/_init.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription à l'événement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <h1>Inscription à l'événement</h1>

    <?php if (is_array($flash)): ?>
        <div class="notice" role="status" aria-live="polite">
            <?= e((string) $flash['message']) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="inscription.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <!-- Honeypot anti-robot : ce champ doit rester invisible pour les humains. -->
        <div class="honeypot" aria-hidden="true">
            <label for="website">Ne pas remplir</label>
            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input
                id="email"
                name="email"
                type="email"
                autocomplete="email"
                maxlength="254"
                required
            >
        </div>

        <div class="field">
            <label for="message">Votre texte</label>
            <textarea
                id="message"
                name="message"
                rows="5"
                maxlength="255"
                aria-describedby="message-help"
                required
            ></textarea>
            <p id="message-help" class="help">255 caractères maximum.</p>
        </div>

        <button type="submit">Envoyer ma demande</button>
    </form>
</main>
</body>
</html>
