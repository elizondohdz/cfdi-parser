<?php

namespace App\Data\Cfdi;

final readonly class CalculatedConceptoData
{
    public function __construct(
        public ConceptoData $concepto,
        public string $importe,
        public string $base,
        public string $iva,
    ) {}
}