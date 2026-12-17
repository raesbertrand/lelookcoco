<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

function dataPageEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$error = '';

if (isset($_GET['download']) && $_GET['download'] === '1') {
    $dataFile = dirname(__DIR__) . '/data/registrations.csv';
    $lockFile = dirname(__DIR__) . '/data/storage.lock';
    $lock = @fopen($lockFile, 'c');

    if ($lock === false || !flock($lock, LOCK_SH)) {
        if (is_resource($lock)) {
            fclose($lock);
        }
        http_response_code(503);
        exit('Stockage temporairement indisponible.');
    }

    try {
        $input = @fopen($dataFile, 'rb');
        if ($input === false) {
            http_response_code(404);
            exit('Aucune inscription validée à exporter.');
        }

        $header = fgetcsv($input, null, ',', '"', '');
        $expectedHeader = ['email_hash', 'message', 'token_hash', 'created_at', 'confirmed_at'];
        if ($header !== $expectedHeader) {
            fclose($input);
            http_response_code(500);
            exit('Le fichier des inscriptions est invalide.');
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="inscriptions-validees-' . date('Y-m-d') . '.csv"');
        echo "\xEF\xBB\xBF";
        $output = fopen('php://output', 'wb');
        fputcsv($output, ['Identifiant e-mail anonymisé', 'Punchline', 'Date de demande', 'Date de validation'], ';', '"', '', "\r\n");

        while (($row = fgetcsv($input, null, ',', '"', '')) !== false) {
            if ($row === [null] || count($row) !== count($expectedHeader)) {
                continue;
            }
            $record = array_combine($expectedHeader, $row);
            $message = (string) $record['message'];
            // Empêche l'interprétation d'une punchline comme formule dans un tableur.
            if ($message !== '' && preg_match('/^[=+\-@\t\r]/u', $message)) {
                $message = "'" . $message;
            }
            fputcsv($output, [
                (string) $record['email_hash'],
                $message,
                (string) $record['created_at'],
                (string) $record['confirmed_at'],
            ], ';', '"', '', "\r\n");
        }

        fclose($input);
        fclose($output);
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="theme-color" content="#650006">
    <title>Télécharger les inscriptions</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-[#650006] px-4 py-10 text-slate-900 antialiased">
<main class="mx-auto max-w-xl">
    <section class="rounded-3xl border border-amber-200 bg-[#fffdf8] p-6 shadow-2xl sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#9b2630]">Téléchargement</p>
        <h1 class="mt-2 text-2xl font-bold">Inscriptions validées</h1>
        <p class="mt-4 leading-6 text-slate-600">Télécharge le fichier CSV contenant les inscriptions confirmées.</p>
        <p class="mt-3 text-sm leading-6 text-slate-500">Les adresses e-mail ne sont pas conservées en clair : le fichier contient leur empreinte anonymisée, la punchline et les dates.</p>
        <a href="data.php?download=1" class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-[#8f1824] px-5 py-3.5 text-center font-semibold text-white shadow-sm transition hover:bg-[#70111b]">
            Télécharger les inscriptions validées (CSV)
        </a>
    </section>
</main>
</body>
</html>
