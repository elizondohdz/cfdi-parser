<?php

namespace App\Factories\Cfdi;

use App\Data\Cfdi\CfdiData;
use App\Data\Cfdi\ComprobanteData;
use App\Data\Cfdi\ConceptoData;
use App\Data\Cfdi\EmisorData;
use App\Data\Cfdi\ReceptorData;

final class CfdiDataFactory
{
    public function fromArray(array $data): CfdiData
    {
        $comprobante = new ComprobanteData(
            version: $data['comprobante']['version'],
            tipoDeComprobante: $data['comprobante']['tipoDeComprobante'],
            exportacion: $data['comprobante']['exportacion'],
            formaPago: $data['comprobante']['formaPago'],
            metodoPago: $data['comprobante']['metodoPago'],
            tipoCambio: $data['comprobante']['tipoCambio'],
            moneda: $data['comprobante']['moneda'],
            lugarExpedicion: $data['comprobante']['lugarExpedicion'],
            serie: $data['comprobante']['serie'],
            folio: $data['comprobante']['folio'],
        );

        $emisor = new EmisorData(
            rfc: $data['emisor']['rfc'],
            nombre: $data['emisor']['nombre'],
            regimenFiscal: $data['emisor']['regimenFiscal'],
        );

        $receptor = new ReceptorData(
            rfc: $data['receptor']['rfc'],
            nombre: $data['receptor']['nombre'],
            regimenFiscalReceptor: $data['receptor']['regimenFiscalReceptor'],
            domicilioFiscalReceptor: $data['receptor']['domicilioFiscalReceptor'],
            usoCFDI: $data['receptor']['usoCFDI'],
        );

        $conceptos = array_map(
            fn (array $concepto) => new ConceptoData(
                cantidad: $concepto['cantidad'],
                claveUnidad: $concepto['claveUnidad'],
                unidad: $concepto['unidad'],
                valorUnitario: $concepto['valorUnitario'],
                claveProdServ: $concepto['claveProdServ'],
                descripcion: $concepto['descripcion'],
                objetoImp: $concepto['objetoImp'],
                iva: $concepto['iva'],
            ),
            $data['conceptos'],
        );

        return new CfdiData(
            comprobante: $comprobante,
            emisor: $emisor,
            receptor: $receptor,
            conceptos: $conceptos,
        );
    }
}