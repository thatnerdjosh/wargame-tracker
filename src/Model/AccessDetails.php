<?php

namespace App\Model;

class AccessDetails 
{
    public function __construct(
        public string $host,
        public string $port,
        public string|null $user,
        public string|null $password,
    ) {

    }
}

