<?php
declare(strict_types=1);

namespace App;

use RuntimeException;

final class CsvStorage
{
    private const HEADER = [
        'email_hash',
        'message',
        'token_hash',
        'created_at',
        'confirmed_at',
    ];

    private string $pendingFile;
    private string $registrationsFile;
    private string $lockFile;

    public function __construct(string $dataDirectory)
    {
        if (!is_dir($dataDirectory) && !mkdir($dataDirectory, 0700, true) && !is_dir($dataDirectory)) {
            throw new RuntimeException('Impossible de créer le répertoire de stockage.');
        }

        $this->pendingFile = $dataDirectory . '/pending.csv';
        $this->registrationsFile = $dataDirectory . '/registrations.csv';
        $this->lockFile = $dataDirectory . '/storage.lock';

        foreach ([$this->pendingFile, $this->registrationsFile] as $file) {
            if (!file_exists($file)) {
                $this->writeRows($file, []);
            }
        }

        @chmod($dataDirectory, 0700);
        @chmod($this->pendingFile, 0600);
        @chmod($this->registrationsFile, 0600);
    }

    /**
     * Ajoute/remplace une demande en attente pour cet e-mail hashé.
     * Une ancienne inscription confirmée n'est pas touchée à ce stade.
     */
    public function savePending(array $row): void
    {
        $this->locked(function () use ($row): void {
            $rows = $this->readRows($this->pendingFile);
            $rows = $this->replaceByEmailHash($rows, $row);
            $this->writeRows($this->pendingFile, $rows);
        });
    }

    /**
     * Confirme une demande si son jeton existe et n'est pas expiré.
     * La confirmation remplace alors l'inscription précédente.
     */
    public function confirmPending(string $tokenHash, int $ttlSeconds): bool
    {
        return $this->locked(function () use ($tokenHash, $ttlSeconds): bool {
            $pending = $this->readRows($this->pendingFile);
            $match = null;
            $remaining = [];

            foreach ($pending as $row) {
                if ($match === null && hash_equals($row['token_hash'], $tokenHash)) {
                    $match = $row;
                } else {
                    $remaining[] = $row;
                }
            }

            if ($match === null) {
                return false;
            }

            $createdAt = strtotime($match['created_at']);
            if ($createdAt === false || $createdAt < time() - $ttlSeconds) {
                $this->writeRows($this->pendingFile, $remaining);
                return false;
            }

            $match['token_hash'] = '';
            $match['confirmed_at'] = date(DATE_ATOM);

            $registrations = $this->readRows($this->registrationsFile);
            $registrations = $this->replaceByEmailHash($registrations, $match);

            // Écrit d'abord l'inscription confirmée, puis retire la demande en attente.
            $this->writeRows($this->registrationsFile, $registrations);
            $this->writeRows($this->pendingFile, $remaining);

            return true;
        });
    }

    private function replaceByEmailHash(array $rows, array $newRow): array
    {
        $result = [];
        $replaced = false;

        foreach ($rows as $row) {
            if (hash_equals($row['email_hash'], $newRow['email_hash'])) {
                if (!$replaced) {
                    $result[] = $newRow;
                    $replaced = true;
                }
                continue;
            }
            $result[] = $row;
        }

        if (!$replaced) {
            $result[] = $newRow;
        }

        return $result;
    }

    private function readRows(string $file): array
    {
        $handle = fopen($file, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Impossible de lire le fichier CSV.');
        }

        try {
            $header = fgetcsv($handle, null, ',', '"', '');
            if ($header === false || $header !== self::HEADER) {
                throw new RuntimeException('En-tête CSV invalide : ' . basename($file));
            }

            $rows = [];
            while (($data = fgetcsv($handle, null, ',', '"', '')) !== false) {
                if ($data === [null] || count($data) !== count(self::HEADER)) {
                    continue;
                }
                $rows[] = array_combine(self::HEADER, $data);
            }
            return $rows;
        } finally {
            fclose($handle);
        }
    }

    private function writeRows(string $file, array $rows): void
    {
        $temporaryFile = $file . '.' . bin2hex(random_bytes(8)) . '.tmp';
        $handle = fopen($temporaryFile, 'xb');

        if ($handle === false) {
            throw new RuntimeException('Impossible de créer le fichier CSV temporaire.');
        }

        try {
            if (fputcsv($handle, self::HEADER, ',', '"', '', "\r\n") === false) {
                throw new RuntimeException('Écriture CSV impossible.');
            }

            foreach ($rows as $row) {
                $values = [];
                foreach (self::HEADER as $column) {
                    $values[] = (string) ($row[$column] ?? '');
                }
                if (fputcsv($handle, $values, ',', '"', '', "\r\n") === false) {
                    throw new RuntimeException('Écriture CSV impossible.');
                }
            }

            if (!fflush($handle)) {
                throw new RuntimeException('Impossible de finaliser le fichier CSV.');
            }
        } finally {
            fclose($handle);
        }

        @chmod($temporaryFile, 0600);
        if (!rename($temporaryFile, $file)) {
            @unlink($temporaryFile);
            throw new RuntimeException('Impossible de remplacer le fichier CSV.');
        }
        @chmod($file, 0600);
    }

    private function locked(callable $callback): mixed
    {
        $lock = fopen($this->lockFile, 'c');
        if ($lock === false) {
            throw new RuntimeException('Impossible d’ouvrir le verrou de stockage.');
        }

        try {
            if (!flock($lock, LOCK_EX)) {
                throw new RuntimeException('Impossible de verrouiller le stockage.');
            }
            return $callback();
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
