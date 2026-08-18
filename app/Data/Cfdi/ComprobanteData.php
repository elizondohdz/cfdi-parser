<?php

namespace App\Data\Cfdi;

final readonly class ComprobanteData
{
    public function __construct(
        public string $version,
        public string $tipoDeComprobante,
        public string $exportacion,
        public string $formaPago,
        public string $metodoPago,
        public string $tipoCambio,
        public string $moneda,
        public string $lugarExpedicion,
        public string $serie,
        public string $folio,
    ) {}
}