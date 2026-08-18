<?php

namespace App\Data\Cfdi;

final readonly class CfdiData
{
    /**
     * @param ConceptoData[] $conceptos
     */
    public function __construct(
        public ComprobanteData $comprobante,
        public EmisorData $emisor,
        public ReceptorData $receptor,
        public array $conceptos,
    ) {}
}