<?php
declare(strict_types=1);

require_once __DIR__ . '/_init.php';

function fail(string $message, int $status = 400): never
{
    http_response_code($status);
    $_SESSION['flash'] = ['message' => $message];
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Méthode non autorisée.');
}

$postedCsrf = (string) ($_POST['csrf_token'] ?? '');
if ($postedCsrf === '' || !hash_equals(csrfToken(), $postedCsrf)) {
    fail('Votre session a expiré. Merci de réessayer.');
}

if (!empty($_POST['website'])) {
    // Réponse neutre afin de ne pas aider les robots à détecter le honeypot.
    $_SESSION['flash'] = ['message' => 'Si les informations sont valides, un e-mail vous sera envoyé.'];
    header('Location: index.php');
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, 'UTF-8') > 254) {
    fail('Veuillez saisir une adresse e-mail valide.');
}
if ($message === '') {
    fail('Veuillez renseigner votre texte.');
}
if (mb_strlen($message, 'UTF-8') > 255) {
    fail('Votre texte ne doit pas dépasser 255 caractères.');
}

$emailNormalized = mb_strtolower($email, 'UTF-8');
$emailHash = hash_hmac('sha256', $emailNormalized, $config['email_hash_secret']);

$token = bin2hex(random_bytes(32));
$tokenHash = hash('sha256', $token);

try {
    $storage->savePending([
        'email_hash' => $emailHash,
        'message' => $message,
        'token_hash' => $tokenHash,
        'created_at' => date(DATE_ATOM),
        'confirmed_at' => '',
    ]);

    $confirmationUrl = $config['base_url'] . '/confirmation.php?token=' . rawurlencode($token);
    $mailer->sendConfirmation($email, $message, $confirmationUrl);
} catch (Throwable $exception) {
    error_log('Erreur inscription : ' . $exception->getMessage());
    fail('L’envoi de l’e-mail n’a pas abouti. Merci de réessayer ultérieurement.', 500);
}

$_SESSION['flash'] = [
    'message' => 'Si les informations sont valides, un e-mail de confirmation vient de vous être envoyé. Le lien est valable 24 heures.',
];
header('Location: index.php');
exit;
