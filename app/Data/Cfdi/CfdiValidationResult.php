<?php

namespace App\Data\Cfdi;

final readonly class CfdiValidationResult
{
    /**
     * @param string[]
     */
    public function __construct(
        public bool $valid,
        public array $errors = [],
    ) {}
}