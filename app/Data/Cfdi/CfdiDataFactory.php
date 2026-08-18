<?php

namespace App\Data\Cfdi;

use Illuminate\Http\Request;

final class CfdiDataFactory
{
    public static function fromArray(array $data): CfdiData
    {
        return new CfdiData(
            comprobante: new ComprobanteData(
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
            ),

            emisor: new EmisorData(
                rfc: $data['emisor']['rfc'],
                nombre: $data['emisor']['nombre'],
                regimenFiscal: $data['emisor']['regimenFiscal'],
            ),

            receptor: new ReceptorData(
                rfc: $data['receptor']['rfc'],
                nombre: $data['receptor']['nombre'],
                regimenFiscalReceptor: $data['receptor']['regimenFiscalReceptor'],
                domicilioFiscalReceptor: $data['receptor']['domicilioFiscalReceptor'],
                usoCFDI: $data['receptor']['usoCFDI'],
            ),

            conceptos: array_map(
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
                $data['conceptos']
            ),
        );
    }
}