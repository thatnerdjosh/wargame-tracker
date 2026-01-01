<?php

namespace App\Repository;

class NotesRepository
{
    private string $notesFile;

    public function __construct(?string $notesFile = null)
    {
        $this->notesFile = $notesFile ?? \dirname(__DIR__, 2) . '/var/wargame-notes.json';
    }

    public function getNote(string $wargameId): string
    {
        return $this->getEntry($wargameId)['notes'];
    }

    public function saveNote(string $wargameId, string $note): void
    {
        $entry = $this->getEntry($wargameId);
        $entry['notes'] = $note;
        $this->saveEntry($wargameId, $entry);
    }

    public function getPassword(string $wargameId): ?string
    {
        return $this->getEntry($wargameId)['password'];
    }

    public function savePassword(string $wargameId, ?string $password): void
    {
        $entry = $this->getEntry($wargameId);
        $entry['password'] = $password ?: null;
        $this->saveEntry($wargameId, $entry);
    }

    public function saveEntry(string $wargameId, array $entry): void
    {
        $notes = $this->readAll();
        $notes[$wargameId] = [
            'notes' => $entry['notes'] ?? '',
            'password' => $entry['password'] ?? null,
        ];

        $this->writeAll($notes);
    }

    private function readAll(): array
    {
        if (!is_file($this->notesFile)) {
            return [];
        }

        $contents = file_get_contents($this->notesFile);
        $decoded = json_decode($contents ?? '', true);

        return is_array($decoded) ? $decoded : [];
    }

    private function getEntry(string $wargameId): array
    {
        $notes = $this->readAll();
        $entry = $notes[$wargameId] ?? ['notes' => '', 'password' => null];

        // Backward compatibility for old string-only storage
        if (!is_array($entry)) {
            $entry = ['notes' => (string) $entry, 'password' => null];
        }

        if (!array_key_exists('notes', $entry)) {
            $entry['notes'] = '';
        }
        if (!array_key_exists('password', $entry)) {
            $entry['password'] = null;
        }

        return $entry;
    }

    private function writeAll(array $notes): void
    {
        $targetDirectory = \dirname($this->notesFile);
        if (!is_dir($targetDirectory)) {
            mkdir($targetDirectory, 0777, true);
        }

        file_put_contents(
            $this->notesFile,
            json_encode($notes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }
}
