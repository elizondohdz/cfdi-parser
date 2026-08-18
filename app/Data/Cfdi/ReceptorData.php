<?php

namespace App\Data\Cfdi;

final readonly class ReceptorData
{
    public function __construct(
        public string $rfc,
        public string $nombre,
        public string $regimenFiscalReceptor,
        public string $domicilioFiscalReceptor,
        public string $usoCFDI,
    ) {}
}