<?php

namespace App\Services\Cfdi;

use App\Data\Cfdi\CfdiCertificateData;

interface CertificateProvider
{
    public function getCertificateData(): CfdiCertificateData;
}