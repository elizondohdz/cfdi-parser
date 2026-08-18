<?php

namespace App\Services\Cfdi;

use App\Data\Cfdi\CfdiValidationResult;
use DOMDocument;
use LibXMLError;
use RuntimeException;

final class CfdiXmlValidator
{
    public function validate(
        DOMDocument $document,
        string $schemaPath,
    ): CfdiValidationResult {
        if (! file_exists($schemaPath)) {
            throw new RuntimeException(
                "CFDI XSD schema not found: {$schemaPath}"
            );
        }

        libxml_use_internal_errors(true);

        libxml_clear_errors();

        try {
            $valid = $document->schemaValidate($schemaPath);

            $errors = $this->getErrors();

            return new CfdiValidationResult(
                valid: $valid,
                errors: $errors,
            );
        } finally {
            libxml_clear_errors();
        }
    }

    /**
     * @return string[]
     */
    private function getErrors(): array
    {
        $errors = [];

        foreach (libxml_get_errors() as $error) {
            $errors[] = $this->formatError($error);
        }

        return $errors;
    }

    private function formatError(
        LibXMLError $error
    ): string {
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