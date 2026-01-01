<?php

namespace App\Repository;

use App\Model\AccessDetails;
use App\Model\Wargame;

class WargameRepository
{
    private const BANDIT_LAST_LEVEL = 33;

    public function __construct(private NotesRepository $notesRepository)
    {
    }

    public function getWargames(): array
    {
        return array(
            "OverTheWire" => $this->buildBanditLevels(),
        );
    }

    public function getAllWargames(): array
    {
        $all = [];

        foreach ($this->getWargames() as $wargames) {
            foreach ($wargames as $wargame) {
                $all[] = $wargame;
            }
        }

        return $all;
    }

    public function find(string $id): ?Wargame
    {
        foreach ($this->getWargames() as $wargames) {
            foreach ($wargames as $wargame) {
                if ($wargame->id === $id) {
                    return $wargame;
                }
            }
        }

        return null;
    }

    private function buildBanditLevels(): array
    {
        $levels = [];

        foreach (range(0, self::BANDIT_LAST_LEVEL) as $levelNumber) {
            $id = sprintf("bandit-%d", $levelNumber);
            $entry = [
                'notes' => $this->notesRepository->getNote($id),
                'password' => $this->notesRepository->getPassword($id),
            ];

            $levels[] = new Wargame(
                id: $id,
                level: sprintf("Bandit Level %d", $levelNumber),
                source: sprintf("https://overthewire.org/wargames/bandit/bandit%d.html", $levelNumber),
                accessDetails: new AccessDetails(
                    host: "bandit.labs.overthewire.org",
                    port: "2220",
                    user: sprintf("bandit%d", $levelNumber),
                    password: $entry['password']
                ),
                notes: $entry['notes']
            );
        }

        return $levels;
    }
}
