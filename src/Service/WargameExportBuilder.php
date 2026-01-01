<?php

namespace App\Service;

use App\Model\Wargame;

class WargameExportBuilder
{
    public function buildMarkdown(Wargame $wargame): string
    {
        $lines = [
            sprintf("# %s", $wargame->level),
            "",
            sprintf("Source: %s", $wargame->source),
            "",
            "## Access",
            sprintf("- Host: %s", $wargame->getAccessDetails()->host),
            sprintf("- Port: %s", $wargame->getAccessDetails()->port),
            sprintf("- User: %s", $wargame->getAccessDetails()->user ?? "n/a"),
            sprintf("- Password: %s", $wargame->getAccessDetails()->password ?? "n/a"),
            "",
            "## Notes",
            $wargame->getNotes() !== '' ? $wargame->getNotes() : "_No notes yet._",
            "",
        ];

        return implode("\n", $lines);
    }

    public function buildMarkdownCollection(array $wargames): string
    {
        $sections = [];

        foreach ($wargames as $wargame) {
            $sections[] = $this->buildMarkdown($wargame);
        }

        return implode("\n---\n\n", $sections);
    }
}
