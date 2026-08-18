<?php

namespace App\Services\Cfdi;

use App\Data\Cfdi\CalculatedConceptoData;
use App\Data\Cfdi\CfdiCalculationData;
use App\Data\Cfdi\CfdiData;
use DateTimeInterface;
use DOMDocument;
use DOMElement;

final class CfdiXmlBuilder
{
    private const CFDI_NAMESPACE = 'http://www.sat.gob.mx/cfd/4';

    private const XSI_NAMESPACE = 'http://www.w3.org/2001/XMLSchema-instance';

    private const SCHEMA_LOCATION =
        'http://www.sat.gob.mx/cfd/4 ' .
        'http://www.sat.gob.mx/sitio_internet/cfd/4/cfdv40.xsd';

    public function build(
        CfdiData $cfdi,
        CfdiCalculationData $calculation,
        DateTimeInterface $date,
        array $certificateData = [],
    ): DOMDocument {
        $document = new DOMDocument('1.0', 'UTF-8');

        $document->formatOutput = true;

        $comprobante = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Comprobante'
        );

        $document->appendChild($comprobante);

        $this->appendComprobanteAttributes(
            $comprobante,
            $cfdi,
            $calculation,
            $date,
            $certificateData
        );

        $this->appendEmisor(
            $document,
            $comprobante,
            $cfdi
        );

        $this->appendReceptor(
            $document,
            $comprobante,
            $cfdi
        );

        $this->appendConceptos(
            $document,
            $comprobante,
            $calculation
        );

        $this->appendGlobalTaxes(
            $document,
            $comprobante,
            $calculation
        );

        return $document;
    }

    private function appendComprobanteAttributes(
        DOMElement $comprobante,
        CfdiData $cfdi,
        CfdiCalculationData $calculation,
        DateTimeInterface $date,
        array $certificateData,
    ): void {
        $comprobante->setAttribute(
            'Version',
            $cfdi->comprobante->version
        );

        $comprobante->setAttribute(
            'Fecha',
            $date->format('Y-m-d\TH:i:s')
        );

        $comprobante->setAttribute(
            'Serie',
            $cfdi->comprobante->serie
        );

        $comprobante->setAttribute(
            'Folio',
            $cfdi->comprobante->folio
        );

        $comprobante->setAttribute(
            'FormaPago',
            $cfdi->comprobante->formaPago
        );

        $comprobante->setAttribute(
            'Sello',
            $certificateData['sello'] ?? 'SELLO_SIMULADO'
        );

        $comprobante->setAttribute(
            'NoCertificado',
            $certificateData['no_certificado']
                ?? '00000000000000000000'
        );

        $comprobante->setAttribute(
            'Certificado',
            $certificateData['certificado']
                ?? 'CERTIFICADO_SIMULADO'
        );

        $comprobante->setAttribute(
            'SubTotal',
            $calculation->subtotal
        );

        $comprobante->setAttribute(
            'Moneda',
            $cfdi->comprobante->moneda
        );

        $comprobante->setAttribute(
            'TipoCambio',
            $cfdi->comprobante->tipoCambio
        );

        $comprobante->setAttribute(
            'Total',
            $calculation->total
        );

        $comprobante->setAttribute(
            'TipoDeComprobante',
            $cfdi->comprobante->tipoDeComprobante
        );

        $comprobante->setAttribute(
            'Exportacion',
            $cfdi->comprobante->exportacion
        );

        $comprobante->setAttribute(
            'MetodoPago',
            $cfdi->comprobante->metodoPago
        );

        $comprobante->setAttribute(
            'LugarExpedicion',
            $cfdi->comprobante->lugarExpedicion
        );

        $comprobante->setAttributeNS(
            self::XSI_NAMESPACE,
            'xsi:schemaLocation',
            self::SCHEMA_LOCATION
        );
    }

    private function appendEmisor(
        DOMDocument $document,
        DOMElement $comprobante,
        CfdiData $cfdi,
    ): void {
        $emisor = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Emisor'
        );

        $emisor->setAttribute(
            'Rfc',
            $cfdi->emisor->rfc
        );

        $emisor->setAttribute(
            'Nombre',
            $cfdi->emisor->nombre
        );

        $emisor->setAttribute(
            'RegimenFiscal',
            $cfdi->emisor->regimenFiscal
        );

        $comprobante->appendChild($emisor);
    }

    private function appendReceptor(
        DOMDocument $document,
        DOMElement $comprobante,
        CfdiData $cfdi,
    ): void {
        $receptor = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Receptor'
        );

        $receptor->setAttribute(
            'Rfc',
            $cfdi->receptor->rfc
        );

        $receptor->setAttribute(
            'Nombre',
            $cfdi->receptor->nombre
        );

        $receptor->setAttribute(
            'DomicilioFiscalReceptor',
            $cfdi->receptor->domicilioFiscalReceptor
        );

        $receptor->setAttribute(
            'RegimenFiscalReceptor',
            $cfdi->receptor->regimenFiscalReceptor
        );

        $receptor->setAttribute(
            'UsoCFDI',
            $cfdi->receptor->usoCFDI
        );

        $comprobante->appendChild($receptor);
    }

    private function appendConceptos(
        DOMDocument $document,
        DOMElement $comprobante,
        CfdiCalculationData $calculation,
    ): void {
        $conceptos = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Conceptos'
        );

        foreach ($calculation->conceptos as $calculatedConcepto) {
            $this->appendConcepto(
                $document,
                $conceptos,
                $calculatedConcepto
            );
        }

        $comprobante->appendChild($conceptos);
    }

    private function appendConcepto(
        DOMDocument $document,
        DOMElement $parent,
        CalculatedConceptoData $calculated,
    ): void {
        $conceptoData = $calculated->concepto;

        $concepto = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Concepto'
        );

        $concepto->setAttribute(
            'ClaveProdServ',
            $conceptoData->claveProdServ
        );

        $concepto->setAttribute(
            'Cantidad',
            $conceptoData->cantidad
        );

        $concepto->setAttribute(
            'ClaveUnidad',
            $conceptoData->claveUnidad
        );

        $concepto->setAttribute(
            'Unidad',
            $conceptoData->unidad
        );

        $concepto->setAttribute(
            'Descripcion',
            $conceptoData->descripcion
        );

        $concepto->setAttribute(
            'ValorUnitario',
            $conceptoData->valorUnitario
        );

        $concepto->setAttribute(
            'Importe',
            $calculated->importe
        );

        $concepto->setAttribute(
            'ObjetoImp',
            $conceptoData->objetoImp
        );

        $this->appendConceptoTaxes(
            $document,
            $concepto,
            $calculated
        );

        $parent->appendChild($concepto);
    }

    private function appendConceptoTaxes(
        DOMDocument $document,
        DOMElement $concepto,
        CalculatedConceptoData $calculated,
    ): void {
        $impuestos = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Impuestos'
        );

        $traslados = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Traslados'
        );

        $traslado = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Traslado'
        );

        $traslado->setAttribute(
            'Base',
            $calculated->base
        );

        $traslado->setAttribute(
            'Impuesto',
            '002'
        );

        $traslado->setAttribute(
            'TipoFactor',
            'Tasa'
        );

        $traslado->setAttribute(
            'TasaOCuota',
            $calculated->concepto->iva
        );

        $traslado->setAttribute(
            'Importe',
            $calculated->iva
        );

        $traslados->appendChild($traslado);
        $impuestos->appendChild($traslados);
        $concepto->appendChild($impuestos);
    }

    private function appendGlobalTaxes(
        DOMDocument $document,
        DOMElement $comprobante,
        CfdiCalculationData $calculation,
    ): void {
        $impuestos = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Impuestos'
        );

        $impuestos->setAttribute(
            'TotalImpuestosTrasladados',
            $calculation->totalImpuestosTrasladados
        );

        $traslados = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Traslados'
        );

        $traslado = $document->createElementNS(
            self::CFDI_NAMESPACE,
            'cfdi:Traslado'
        );

        $traslado->setAttribute(
            'Base',
            $calculation->subtotal
        );

        $traslado->setAttribute(
            'Impuesto',
            '002'
        );

        $traslado->setAttribute(
            'TipoFactor',
            'Tasa'
        );

        $traslado->setAttribute(
            'TasaOCuota',
            '0.160000'
        );

        $traslado->setAttribute(
            'Importe',
            $calculation->totalImpuestosTrasladados
        );

        $traslados->appendChild($traslado);
        $impuestos->appendChild($traslados);
        $comprobante->appendChild($impuestos);
    }
}