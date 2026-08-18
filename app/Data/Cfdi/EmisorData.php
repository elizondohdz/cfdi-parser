<?php

namespace App\Data\Cfdi;

final readonly class EmisorData
{
    public function __construct(
        public string $rfc,
        public string $nombre,
        public string $regimenFiscal,
    ) {}
}