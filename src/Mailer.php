<?php
declare(strict_types=1);

namespace App;

use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

final class Mailer
{
    public function __construct(private readonly array $smtp)
    {
    }

    public function sendConfirmation(string $recipient, string $message, string $confirmationUrl): void
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->smtp['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtp['username'];
            $mail->Password = $this->smtp['password'];
            $mail->Port = $this->smtp['port'];
            $mail->CharSet = PHPMailer::CHARSET_UTF8;

            if ($this->smtp['encryption'] === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->setFrom($this->smtp['from'], $this->smtp['from_name']);
            $mail->addAddress($recipient);
            $mail->isHTML(true);
            $mail->Subject = 'Confirmez votre inscription';

            $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
            $safeUrl = htmlspecialchars($confirmationUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            $mail->Body = <<<HTML
<!doctype html>
<html lang="fr">
<head><meta charset="UTF-8"></head>
<body>
  <p>Bonjour,</p>
  <p>Vous avez demandé une inscription à notre événement.</p>
  <p>Voici le texte que vous avez renseigné :</p>
  <blockquote>{$safeMessage}</blockquote>
  <p>Pour confirmer votre inscription, cliquez sur le lien suivant :</p>
  <p><a href="{$safeUrl}">Confirmer mon inscription</a></p>
  <p>Ce lien est valable 24 heures. Si vous n'êtes pas à l'origine de cette demande, ignorez ce message.</p>
</body>
</html>
HTML;

            $mail->AltBody =
                "Bonjour,\n\n"
                . "Vous avez demandé une inscription à notre événement.\n\n"
                . "Votre texte :\n"
                . $message
                . "\n\nConfirmez votre inscription en ouvrant ce lien :\n"
                . $confirmationUrl
                . "\n\nCe lien est valable 24 heures. Si vous n'êtes pas à l'origine de cette demande, ignorez ce message.";

            $mail->send();
        } catch (\Throwable $exception) {
            // Ne pas journaliser le message, le jeton ou le mot de passe SMTP.
            throw new RuntimeException('L’envoi de l’e-mail a échoué.', 0, $exception);
        }
    }
}
