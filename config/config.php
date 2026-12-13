<?php
declare(strict_types=1);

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
