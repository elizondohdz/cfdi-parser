<?php

namespace App\Data\Cfdi;

final readonly class ConceptoData
{
    public function __construct(
        public string $cantidad,
        public string $claveUnidad,
        public string $unidad,
        public string $valorUnitario,
        public string $claveProdServ,
        public string $descripcion,
        public string $objetoImp,
        public string $iva,
    ) {}
}