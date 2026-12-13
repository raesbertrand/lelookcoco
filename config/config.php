<?php
declare(strict_types=1);

$envFile = dirname(__DIR__) . '/.env';

if (!is_file($envFile) || !is_readable($envFile)) {
    throw new RuntimeException(
        'Fichier .env absent ou illisible : ' . $envFile
    );
}

$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    $line = trim($line);

    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }

    if (!str_contains($line, '=')) {
        continue;
    }

    [$name, $value] = explode('=', $line, 2);

    $name = trim($name);
    $value = trim($value);

    if ($name === '') {
        continue;
    }

    // Retirer les guillemets éventuels
    if (
        strlen($value) >= 2 &&
        (($value[0] === '"' && substr($value, -1) === '"') ||
         ($value[0] === "'" && substr($value, -1) === "'"))
    ) {
        $value = substr($value, 1, -1);
    }

    $_ENV[$name] = $value;
    putenv("$name=$value");
}


return [
    'base_url' => rtrim((string) getenv('APP_BASE_URL'), '/'),
    'timezone' => getenv('APP_TIMEZONE') ?: 'Europe/Paris',
    'email_hash_secret' => (string) getenv('EMAIL_HASH_SECRET'),
    'mail' => [
        'sender_email' => (string) getenv('MAIL_FROM'),
        'sender_name' => (string) (getenv('MAIL_FROM_NAME') ?: 'Inscriptions événement'),
    ],
    'pending_ttl_seconds' => 24 * 60 * 60,
];
