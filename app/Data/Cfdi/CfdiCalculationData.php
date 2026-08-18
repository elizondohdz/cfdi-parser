<?php

namespace App\Data\Cfdi;

final readonly class CfdiCalculationData
{
    /**
     * @param CalculatedConceptoData[] $conceptos
     */
    public function __construct(
        public array $conceptos,
        public string $subtotal,
        public string $totalImpuestosTrasladados,
        public string $total,
    ) {}
}