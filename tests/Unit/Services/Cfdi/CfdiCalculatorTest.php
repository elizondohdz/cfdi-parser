<?php

namespace Tests\Unit\Services\Cfdi;

use App\Data\Cfdi\CfdiDataFactory;
use App\Services\Cfdi\CfdiCalculator;
use Tests\TestCase;

class CfdiCalculatorTest extends TestCase
{
    public function test_it_calculates_the_cfdi_totals(): void
    {
        $data = json_decode(
            file_get_contents(
                base_path(
                    'resources/cfdi/input/example.json'
                )
            ),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        $cfdi = (new CfdiDataFactory())
            ->fromArray($data);

        $calculation = (new CfdiCalculator())
            ->calculate($cfdi);

        $this->assertSame(
            '8026.46',
            $calculation->subtotal
        );

        $this->assertSame(
            '1284.23',
            $calculation->totalImpuestosTrasladados
        );

        $this->assertSame(
            '9310.69',
            $calculation->total
        );

        $this->assertSame(
            '2296.26',
            $calculation->conceptos[0]->importe
        );

        $this->assertSame(
            '367.40',
            $calculation->conceptos[0]->iva
        );

        $this->assertSame(
            '5567.40',
            $calculation->conceptos[1]->importe
        );

        $this->assertSame(
            '890.78',
            $calculation->conceptos[1]->iva
        );

        $this->assertSame(
            '162.80',
            $calculation->conceptos[2]->importe
        );

        $this->assertSame(
            '26.05',
            $calculation->conceptos[2]->iva
        );
    }



    public function test_calculates_cfdi_totals_correctly(): void
    {
        $jsonPath = base_path('resources/cfdi/input/enegence.json');

        $data = json_decode(
            file_get_contents($jsonPath),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $cfdi = app(CfdiDataFactory::class)
            ->fromArray($data);

        $calculator = app(CfdiCalculator::class);

        $result = $calculator->calculate($cfdi);

        $this->assertSame(
            '8026.46',
            $result->subtotal
        );

        $this->assertSame(
            '1284.23',
            $result->totalImpuestosTrasladados
        );

        $this->assertSame(
            '9310.69',
            $result->total
        );
    }
}