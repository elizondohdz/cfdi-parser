<?php

namespace App\Services\Cfdi;

use App\Data\Cfdi\CfdiData;
use App\Data\Cfdi\CfdiValidationResult;
use App\Exceptions\Cfdi\CfdiValidationException;
use DOMDocument;

final class CfdiService
{
    public function __construct(
        private CfdiCalculator $calculator,
        private CfdiXmlBuilder $builder,
        private CfdiXmlValidator $validator,
    ) {}

    /**
     * @return array{
     *     xml: DOMDocument,
     *     validation: CfdiValidationResult
     * }
     */
    public function generate(
        CfdiData $cfdi,
        string $schemaPath,
        array $certificateData = [],
    ): array {
        $calculation = $this->calculator->calculate($cfdi);

        $xml = $this->builder->build(
            cfdi: $cfdi,
            calculation: $calculation,
            date: now(),
            certificateData: $certificateData,
        );

        $validation = $this->validator->validate(
            document: $xml,
            schemaPath: $schemaPath,
        );

        if (! $validation->valid) {
            throw new CfdiValidationException(
                'El CFDI generado no es válido contra el esquema XSD.',
                $validation->errors,
            );
        }

        return [
            'xml' => $xml,
            'validation' => $validation,
        ];
    }

    public function generateFile(
    CfdiData $cfdi,
    string $schemaPath,
    string $outputPath,
    ): string {
        $result = $this->generate(
            cfdi: $cfdi,
            schemaPath: $schemaPath,
        );

        /** @var DOMDocument $document */
        $document = $result['xml'];

        $directory = dirname($outputPath);

        if (! is_dir($directory)) {
            mkdir(
                $directory,
                0755,
                true
            );
        }

        $document->save($outputPath);

        return $outputPath;
    }
}