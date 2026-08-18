<?php

namespace App\Data\Cfdi;

final readonly class CfdiCertificateData
{
    public function __construct(
        public string $noCertificado,
        public string $certificado,
        public string $sello,
    ) {}
}