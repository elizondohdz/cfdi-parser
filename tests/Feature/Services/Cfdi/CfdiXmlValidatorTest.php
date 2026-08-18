<?php

namespace Tests\Unit\Services\Cfdi;

use App\Data\Cfdi\CfdiData;
use App\Data\Cfdi\CfdiDataFactory;
use App\Data\Cfdi\ComprobanteData;
use App\Data\Cfdi\ConceptoData;
use App\Data\Cfdi\EmisorData;
use App\Data\Cfdi\ReceptorData;
use App\Services\Cfdi\CfdiCalculator;
use App\Services\Cfdi\CfdiXmlBuilder;
use App\Services\Cfdi\CfdiXmlValidator;
use DateTimeImmutable;
use DOMDocument;
use Tests\TestCase;

class CfdiXmlValidatorTest extends TestCase
{
    private function createXml()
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

        return (new CfdiXmlBuilder())
            ->build(
                $cfdi,
                $calculation,
                new DateTimeImmutable(
                    '2026-08-17 12:00:00'
                )
            );
    }

    public function test_it_validates_a_valid_cfdi(): void
    {
        $xml = $this->createXml();

        $validator = new CfdiXmlValidator();

        $result = $validator->validate(
            $xml,
            base_path(
                'resources/cfdi/xsd/cfdv40.xsd'
            )
        );

        $this->assertTrue(
            $result->valid,
            implode("\n", $result->errors)
        );

        $this->assertEmpty(
            $result->errors
        );
    }


    public function test_it_detects_an_invalid_cfdi(): void
    {
        $xml = $this->createXml();

        $root = $xml->documentElement;

        $root->setAttribute(
            'Version',
            '3.3'
        );

        $validator = new CfdiXmlValidator();

        $result = $validator->validate(
            $xml,
            base_path(
                'resources/cfdi/xsd/cfdv40.xsd'
            )
        );

        $this->assertFalse(
            $result->valid
        );

        $this->assertNotEmpty(
            $result->errors
        );
    }


    private function xsdPath(): string

    {

        return resource_path(

            'cfdi/xsd/cfdv40.xsd'

        );

    }

    public function test_valid_cfdi_is_accepted(): void
{
    $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<cfdi:Comprobante
    xmlns:cfdi="http://www.sat.gob.mx/cfd/4"
    Version="4.0"
    Fecha="2026-08-18T10:00:00"
    Sello="TEST_SEAL"
    NoCertificado="00000000000000000001"
    Certificado="TEST_CERTIFICATE"
    SubTotal="100.00"
    Moneda="MXN"
    Total="116.00"
    TipoDeComprobante="I"
    Exportacion="01"
    LugarExpedicion="91000">

    <cfdi:Emisor
        Rfc="AAA010101AAA"
        Nombre="EMPRESA DE PRUEBA"
        RegimenFiscal="601"/>

    <cfdi:Receptor
        Rfc="XAXX010101000"
        Nombre="PUBLICO EN GENERAL"
        DomicilioFiscalReceptor="91000"
        RegimenFiscalReceptor="616"
        UsoCFDI="S01"/>

    <cfdi:Conceptos>
        <cfdi:Concepto
            ClaveProdServ="01010101"
            Cantidad="1"
            ClaveUnidad="H87"
            Descripcion="Producto de prueba"
            ValorUnitario="100.00"
            Importe="100.00"
            ObjetoImp="02">

            <cfdi:Impuestos>
                <cfdi:Traslados>
                    <cfdi:Traslado
                        Base="100.00"
                        Impuesto="002"
                        TipoFactor="Tasa"
                        TasaOCuota="0.160000"
                        Importe="16.00"/>
                </cfdi:Traslados>
            </cfdi:Impuestos>

        </cfdi:Concepto>
    </cfdi:Conceptos>

    <cfdi:Impuestos
        TotalImpuestosTrasladados="16.00">

        <cfdi:Traslados>
            <cfdi:Traslado
                Base="100.00"
                Impuesto="002"
                TipoFactor="Tasa"
                TasaOCuota="0.160000"
                Importe="16.00"/>
        </cfdi:Traslados>

    </cfdi:Impuestos>

</cfdi:Comprobante>
XML;

    $document = new DOMDocument();

    $this->assertTrue(
        $document->loadXML($xml)
    );

    $validator = app(CfdiXmlValidator::class);

    $result = $validator->validate(
        $document,
        $this->xsdPath()
    );

    $this->assertTrue(
        $result->valid,
        implode("\n", $result->errors)
    );

    $this->assertEmpty($result->errors);
}

    public function test_invalid_cfdi_is_rejected(): void

    {

    $xml = <<<XML

    <?xml version="1.0" encoding="UTF-8"?>

    <cfdi:Comprobante

    xmlns:cfdi="http://www.sat.gob.mx/cfd/4"

    Version="4.0"

    Fecha="2026-08-18T10:00:00"

    Sello="TEST_SEAL"

    NoCertificado="INVALID"

    Certificado="TEST_CERTIFICATE"

    SubTotal="100.00"

    Moneda="MXN"

    Total="116.00"

    TipoDeComprobante="I"

    Exportacion="01"

    LugarExpedicion="91000">

    <cfdi:Emisor

        Rfc="AAA010101AAA"

        Nombre="EMPRESA DE PRUEBA"

        RegimenFiscal="601"/>

</cfdi:Comprobante>

XML;

        $document = new DOMDocument();

        $document->loadXML($xml);

        $validator = app(CfdiXmlValidator::class);

        $result = $validator->validate(

            $document,

            $this->xsdPath()

        );

        $this->assertFalse($result->valid);

        $this->assertNotEmpty($result->errors);

    }

    public function test_complete_cfdi_generation_and_validation_flow(): void
    {
        $cfdi = $this->validCfdiData();

        $calculator = app(CfdiCalculator::class);
        $builder = app(CfdiXmlBuilder::class);
        $validator = app(CfdiXmlValidator::class);

        $calculation = $calculator->calculate($cfdi);

        $document = $builder->build(
            $cfdi,
            $calculation,
            new DateTimeImmutable('2026-08-18 10:00:00')
        );

        $result = $validator->validate(
            $document,
            $this->xsdPath()
        );

        $this->assertTrue(
            $result->valid,
            implode("\n", $result->errors)
        );

        $this->assertEmpty($result->errors);

        $this->assertSame(
            '100.00',
            $calculation->subtotal
        );

        $this->assertSame(
            '16.00',
            $calculation->totalImpuestosTrasladados
        );

        $this->assertSame(
            '116.00',
            $calculation->total
        );
    }

    private function validCfdiData(): CfdiData
    {
        return new CfdiData(
            comprobante: new ComprobanteData(
                version: '4.0',
                tipoDeComprobante: 'I',
                exportacion: '01',
                formaPago: '01',
                metodoPago: 'PUE',
                tipoCambio: '1',
                moneda: 'MXN',
                lugarExpedicion: '91000',
                serie: 'TEST',
                folio: '1',
            ),

            emisor: new EmisorData(
                rfc: 'AAA010101AAA',
                nombre: 'EMPRESA DE PRUEBA',
                regimenFiscal: '601',
            ),

            receptor: new ReceptorData(
                rfc: 'XAXX010101000',
                nombre: 'PUBLICO EN GENERAL',
                regimenFiscalReceptor: '616',
                domicilioFiscalReceptor: '91000',
                usoCFDI: 'S01',
            ),

            conceptos: [
                new ConceptoData(
                    cantidad: '1',
                    claveUnidad: 'H87',
                    unidad: 'Pieza',
                    valorUnitario: '100.00',
                    claveProdServ: '01010101',
                    descripcion: 'Producto de prueba',
                    objetoImp: '02',
                    iva: '0.160000',
                ),
            ],
        );
    }
}