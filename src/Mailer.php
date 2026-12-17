<?php
declare(strict_types=1);

namespace App;

use RuntimeException;

final class Mailer
{
    public function __construct(
        private readonly string $senderEmail,
        private readonly string $senderName
    ) {
        if (!filter_var($senderEmail, FILTER_VALIDATE_EMAIL)
            || preg_match('/[\r\n]/', $senderName)) {
            throw new RuntimeException('Configuration expéditeur invalide.');
        }
    }

    public function sendConfirmation(
        string $recipient,
        string $message,
        string $confirmationUrl
    ): void {
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Adresse destinataire invalide.');
        }

        $subject = 'Confirmez votre inscription';
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $encodedSender = '=?UTF-8?B?' . base64_encode($this->senderName) . '?=';

        $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
        $safeUrl = htmlspecialchars($confirmationUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $html = <<<HTML
<!doctype html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Confirmation punchline nouvel an 2027</title></head>
<body>
<p>Bonjour,</p>
<p>On verra si tu as le look !</p>
<p>Voici le texte que tu as renseigné :</p>
<blockquote>{$safeMessage}</blockquote>
<p><a href="{$safeUrl}">Confirme ta punch line en cliquant ici</a></p>
<p>Ce lien est valable 24 heures. Si vous n'êtes pas à l'origine de cette demande, ignorez ce message.</p>
</body>
</html>
HTML;

        $plain = "Bonjour,\n\nOn verra si tu as le look !\n\n"
            . "Voici le texte que tu as renseigné :\n" . $message . "\\n\\n"
            . "Confirme ta punch line en cliquant ici :\\n" . $confirmationUrl . "\\n\\n"
            . "Ce lien est valable 24 heures.";

        $boundary = '=_Part_' . bin2hex(random_bytes(16));
        $body = "--{$boundary}\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: 8bit\r\n\r\n"
            . $plain . "\r\n"
            . "--{$boundary}\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: 8bit\r\n\r\n"
            . $html . "\r\n"
            . "--{$boundary}--\r\n";

        $headers = [
            'From: ' . $encodedSender . ' <' . $this->senderEmail . '>',
            'Reply-To: ' . $this->senderEmail,
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
            'X-Mailer: PHP/' . PHP_VERSION,
        ];

        // true signifie accepté pour traitement par le système mail local,
        // pas nécessairement livré dans la boîte du destinataire.
        if (!mail($recipient, $encodedSubject, $body, implode("\r\n", $headers))) {
            throw new RuntimeException('Le serveur n’a pas accepté le message pour envoi.');
        }
    }
}
