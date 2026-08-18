<?php

namespace App\Exceptions\Cfdi;

use RuntimeException;

final class CfdiValidationException extends RuntimeException
{
    /**
     * @param string[] $errors
     */
    public function __construct(
        string $message,
        public readonly array $errors = [],
    ) {
        parent::__construct($message);
    }
}