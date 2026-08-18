<?php

namespace Tests\Unit\Services\Cfdi;

use App\Data\Cfdi\CfdiData;
use App\Data\Cfdi\CfdiValidationResult;
use App\Data\Cfdi\ComprobanteData;
use App\Data\Cfdi\ConceptoData;
use App\Data\Cfdi\EmisorData;
use App\Data\Cfdi\ReceptorData;
use App\Exceptions\Cfdi\CfdiValidationException;
use App\Factories\Cfdi\CfdiDataFactory;
use App\Services\Cfdi\CfdiCalculator;
use App\Services\Cfdi\CfdiService;
use App\Services\Cfdi\CfdiXmlBuilder;
use App\Services\Cfdi\CfdiXmlValidator;
use DOMDocument;
use PHPUnit\Framework\TestCase;

class CfdiServiceTest extends TestCase
{
    public function test_cfdi_generation_flow_is_successful(): void
    {
        $cfdi = $this->validCfdiData();

        $service = new CfdiService(
            new CfdiCalculator(),
            new CfdiXmlBuilder(),
            new CfdiXmlValidator(),
        );

        $result = $service->generate(
            cfdi: $cfdi,
            schemaPath: $this->xsdPath(),
        );

        $this->assertInstanceOf(
            DOMDocument::class,
            $result['xml']
        );

        $this->assertTrue(
            $result['validation']->valid,
            implode("\n", $result['validation']->errors)
        );

        $this->assertEmpty(
            $result['validation']->errors
        );
    }   

    public function test_invalid_generated_cfdi_throws_validation_exception(): void
    {
        $cfdi = $this->invalidCfdiData();

        $service = app(CfdiService::class);

        $this->expectException(
            CfdiValidationException::class
        );

        $this->expectExceptionMessage(
            'El CFDI generado no es válido contra el esquema XSD.'
        );

        $service->generate(
            cfdi: $cfdi,
            schemaPath: $this->xsdPath(),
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
    private function invalidCfdiData(): CfdiData
    {
        return new CfdiData(
            comprobante: $this->validCfdiData()->comprobante,
            emisor: $this->validCfdiData()->emisor,
            receptor: $this->validCfdiData()->receptor,
            conceptos: [
                new ConceptoData(
                    cantidad: '1',
                    claveUnidad: 'H87',
                    unidad: 'Pieza',
                    valorUnitario: '100.00',
                    claveProdServ: '01010101',
                    descripcion: 'Producto de prueba',
                    objetoImp: 'INVALIDO',
                    iva: '0.160000',
                ),
            ],
        );
    }

    private function xsdPath(): string
    {
        return dirname(__DIR__, 3)
            .'/../resources/cfdi/xsd/cfdv40.xsd';
    }


    public function test_cfdi_can_be_generated_as_xml_file(): void
    {
        $cfdi = $this->validCfdiData();

        $outputPath = sys_get_temp_dir() . '/cfdi-test.xml';

        $service = app(CfdiService::class);

        $result = $service->generateFile(
            cfdi: $cfdi,
            schemaPath: $this->xsdPath(),
            outputPath: $outputPath,
        );

        $this->assertSame(
            $outputPath,
            $result
        );

        $this->assertFileExists($outputPath);

        $document = new DOMDocument();

        $this->assertTrue(
            $document->load($outputPath)
        );

        $this->assertSame(
            'Comprobante',
            $document->documentElement->localName
        );

        $this->assertSame(
            'http://www.sat.gob.mx/cfd/4',
            $document->documentElement->namespaceURI
        );

        unlink($outputPath);
    }
  

}
