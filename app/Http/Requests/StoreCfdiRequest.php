<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCfdiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'comprobante' => ['required', 'array'],
            'comprobante.version' => ['required', 'string'],
            'comprobante.tipoDeComprobante' => ['required', 'string'],
            'comprobante.exportacion' => ['required', 'string'],
            'comprobante.formaPago' => ['required', 'string'],
            'comprobante.metodoPago' => ['required', 'string'],
            'comprobante.tipoCambio' => ['required', 'numeric'],
            'comprobante.moneda' => ['required', 'string'],
            'comprobante.lugarExpedicion' => ['required', 'string'],
            'comprobante.serie' => ['required', 'string'],
            'comprobante.folio' => ['required', 'string'],

            'emisor' => ['required', 'array'],
            'emisor.rfc' => ['required', 'string'],
            'emisor.nombre' => ['required', 'string'],
            'emisor.regimenFiscal' => ['required', 'string'],

            'receptor' => ['required', 'array'],
            'receptor.rfc' => ['required', 'string'],
            'receptor.nombre' => ['required', 'string'],
            'receptor.regimenFiscalReceptor' => ['required', 'string'],
            'receptor.domicilioFiscalReceptor' => ['required', 'string'],
            'receptor.usoCFDI' => ['required', 'string'],

            'conceptos' => ['required', 'array', 'min:1'],

            'conceptos.*.cantidad' => ['required', 'numeric'],
            'conceptos.*.claveUnidad' => ['required', 'string'],
            'conceptos.*.unidad' => ['required', 'string'],
            'conceptos.*.valorUnitario' => ['required', 'numeric'],
            'conceptos.*.claveProdServ' => ['required', 'string'],
            'conceptos.*.descripcion' => ['required', 'string'],
            'conceptos.*.objetoImp' => ['required', 'string'],
            'conceptos.*.iva' => ['required', 'numeric'],
        ];
    }
}