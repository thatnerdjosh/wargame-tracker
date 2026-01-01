<?php

namespace App\Model;

class Wargame
{
    public function __construct(
        public string $id,
        public string $level,
        public string $source,

        private AccessDetails $accessDetails,
        private string $notes = '',
    ) {
    }

    public function getAccessDetails(): AccessDetails
    {
        return $this->accessDetails;
    }

    public function getNotes(): string
    {
        return $this->notes;
    }

    public function withNotes(string $notes): self
    {
        $clone = clone $this;
        $clone->notes = $notes;

        return $clone;
    }
}
