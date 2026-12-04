<?php
declare(strict_types=1);

require_once __DIR__ . '/_init.php';

$message = null;
$status = 200;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedCsrf = (string) ($_POST['csrf_token'] ?? '');
    if ($postedCsrf === '' || !hash_equals(csrfToken(), $postedCsrf)) {
        $message = 'Votre session a expiré. Merci de rouvrir le lien reçu par e-mail.';
        $status = 400;
    } else {
        $token = (string) ($_POST['token'] ?? '');

        if (!preg_match('/\\A[a-f0-9]{64}\\z/', $token)) {
            $message = 'Ce lien de confirmation est invalide.';
            $status = 400;
        } else {
            try {
                $confirmed = $storage->confirmPending(
                    hash('sha256', $token),
                    $config['pending_ttl_seconds']
                );
                $message = $confirmed
                    ? 'Votre inscription est confirmée. Merci !'
                    : 'Ce lien est invalide, a déjà été utilisé ou a expiré. Vous pouvez effectuer une nouvelle demande.';
                $status = $confirmed ? 200 : 400;
            } catch (Throwable $exception) {
                error_log('Erreur confirmation : ' . $exception->getMessage());
                $message = 'Une erreur technique est survenue. Merci de réessayer plus tard.';
                $status = 500;
            }
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $token = (string) ($_GET['token'] ?? '');
    if (!preg_match('/\\A[a-f0-9]{64}\\z/', $token)) {
        $message = 'Ce lien de confirmation est invalide.';
        $status = 400;
    }
} else {
    header('Allow: GET, POST');
    http_response_code(405);
    exit('Méthode non autorisée.');
}

http_response_code($status);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>Confirmation de l'inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <h1>Confirmation</h1>
    <?php if ($message !== null): ?>
        <p role="status" aria-live="polite"><?= e($message) ?></p>
    <?php else: ?>
        <p>Pour terminer votre inscription, confirmez votre demande :</p>
        <form method="post" action="confirmation.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <button type="submit">Confirmer mon inscription</button>
        </form>
    <?php endif; ?>
    <p><a href="index.php">Retour au formulaire</a></p>
</main>
</body>
</html>
