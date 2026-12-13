<?php
declare(strict_types=1);

use App\CsvStorage;
use App\Mailer;

require_once __DIR__ . '/CsvStorage.php';
require_once __DIR__ . '/Mailer.php';

$config = require dirname(__DIR__) . '/config/config.php';
date_default_timezone_set($config['timezone']);

if ($config['base_url'] === '' || !filter_var($config['base_url'], FILTER_VALIDATE_URL)) {
    throw new RuntimeException('APP_BASE_URL est absent ou invalide.');
}
if (strlen($config['email_hash_secret']) < 32) {
    throw new RuntimeException('EMAIL_HASH_SECRET doit contenir au moins 32 caractères.');
}
if (!filter_var($config['mail']['sender_email'], FILTER_VALIDATE_EMAIL)) {
    throw new RuntimeException('MAIL_FROM est absent ou invalide.');
}

$dataDir = dirname(__DIR__) . '/data';
$storage = new CsvStorage($dataDir);
$mailer = new Mailer($config['mail']['sender_email'], $config['mail']['sender_name']);
