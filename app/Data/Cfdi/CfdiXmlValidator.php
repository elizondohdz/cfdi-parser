<?php

namespace App\Services\Cfdi;

use App\Data\Cfdi\CfdiValidationResult;
use DOMDocument;
use LibXMLError;

final class CfdiXmlValidator
{
    /**
     * Validar un XML contra un esquema XSD
     */
    public function validate(
        DOMDocument $document,
        string $xsdPath,
    ): CfdiValidationResult {
        if (! file_exists($xsdPath)) {
            return new CfdiValidationResult(
                valid: false,
                errors: [
                    "XSD file not found: {$xsdPath}",
                ],
            );
        }

        libxml_use_internal_errors(true);
        libxml_clear_errors();

        $valid = $document->schemaValidate($xsdPath);

        $errors = array_map(
            fn (LibXMLError $error): string => $this->formatError($error),
            libxml_get_errors()
        );

        libxml_clear_errors();

        return new CfdiValidationResult(
            valid: $valid,
            errors: $errors,
        );
    }

    private function formatError(LibXMLError $error): string
    {
        $level = match ($error->level) {
            LIBXML_ERR_WARNING => 'WARNING',
            LIBXML_ERR_ERROR => 'ERROR',
            LIBXML_ERR_FATAL => 'FATAL',
            default => 'UNKNOWN',
        };

        return sprintf(
            '[%s] Line %d, column %d: %s',
            $level,
            $error->line,
            $error->column,
            trim($error->message)
        );
    }
}