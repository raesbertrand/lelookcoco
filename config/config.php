<?php
declare(strict_types=1);

/**
 * Configuration lue depuis les variables d'environnement.
 * Ne placez jamais les secrets dans le répertoire public.
 */
return [
    'base_url' => rtrim((string) getenv('APP_BASE_URL'), '/'),
    'timezone' => getenv('APP_TIMEZONE') ?: 'Europe/Paris',
    'email_hash_secret' => (string) getenv('EMAIL_HASH_SECRET'),
    'smtp' => [
        'host' => (string) getenv('SMTP_HOST'),
        'port' => (int) (getenv('SMTP_PORT') ?: 587),
        'username' => (string) getenv('SMTP_USERNAME'),
        'password' => (string) getenv('SMTP_PASSWORD'),
        'encryption' => strtolower((string) (getenv('SMTP_ENCRYPTION') ?: 'tls')),
        'from' => (string) getenv('MAIL_FROM'),
        'from_name' => (string) (getenv('MAIL_FROM_NAME') ?: 'Inscriptions événement'),
    ],
    'pending_ttl_seconds' => 24 * 60 * 60,
];
