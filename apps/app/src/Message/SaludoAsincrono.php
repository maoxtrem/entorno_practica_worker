<?php

namespace App\Message;

class SaludoAsincrono
{
    public function __construct(
        public readonly string $nombre
    ) {}
}