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

        if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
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
    if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            background-color: #650006;
            background-image: linear-gradient(rgba(35, 0, 0, .22), rgba(35, 0, 0, .22)), url("images/fond-carnaval.webp");
            background-size: cover;
            background-position: center top;
            background-attachment: fixed;
        }
        :focus-visible { outline: 3px solid #d6a84b; outline-offset: 3px; }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center px-4 py-10 text-slate-900 antialiased">
<main class="w-full max-w-xl rounded-3xl border border-amber-200/80 bg-[#fffdf8]/95 p-7 shadow-xl backdrop-blur-sm sm:p-10">
    <span class="inline-flex rounded-full bg-[#7b1720]/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#7b1720]">Inscription</span>
    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-950">Confirmation</h1>
    <?php if ($message !== null): ?>
        <p class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4 leading-7 text-slate-700" role="status" aria-live="polite"><?= e($message) ?></p>
    <?php else: ?>
        <p class="mt-4 leading-7 text-slate-600">Pour terminer ton inscription, confirme ta demande en cliquant sur le bouton ci-dessous.</p>
        <form class="mt-7" method="post" action="confirmation.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <button type="submit" class="w-full rounded-xl bg-[#8f1824] px-5 py-3.5 font-semibold text-white transition hover:bg-[#70111b]">Confirmer mon inscription</button>
        </form>
    <?php endif; ?>
    <p class="mt-7 text-sm"><a class="font-semibold text-[#8f1824] underline decoration-amber-400 underline-offset-4 hover:text-[#560c14]" href="index.php">Retour au formulaire</a></p>
</main>
</body>
</html>
