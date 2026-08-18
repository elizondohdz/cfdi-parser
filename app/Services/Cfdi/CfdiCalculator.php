<?php

namespace App\Services\Cfdi;

use App\Data\Cfdi\CalculatedConceptoData;
use App\Data\Cfdi\CfdiCalculationData;
use App\Data\Cfdi\CfdiData;
use App\Support\Money;

final class CfdiCalculator
{
    public function calculate(
        CfdiData $cfdi
    ): CfdiCalculationData {
        $conceptos = [];
        $subtotal = Money::of('0');
        $totalIva = Money::of('0');

        foreach ($cfdi->conceptos as $concepto) {
            $importe = Money::of($concepto->cantidad)
                ->multiply($concepto->valorUnitario)
                ->round();

            $base = $importe;

            $iva = $base
                ->multiply($concepto->iva)
                ->round();

            $conceptos[] = new CalculatedConceptoData(
                concepto: $concepto,
                importe: $importe->toString(),
                base: $base->toString(),
                iva: $iva->toString(),
            );

            $subtotal = $subtotal->add($importe);
            $totalIva = $totalIva->add($iva);
        }

        $subtotal = $subtotal->round();
        $totalIva = $totalIva->round();

        $total = $subtotal
            ->add($totalIva)
            ->round();

        return new CfdiCalculationData(
            conceptos: $conceptos,
            subtotal: $subtotal->toString(),
            totalImpuestosTrasladados: $totalIva->toString(),
            total: $total->toString(),
        );
    }
}