<?php

namespace App\Services\Cfdi;

use App\Data\Cfdi\CfdiCertificateData;

final class TestCertificateProvider implements CertificateProvider
{
    public function getCertificateData(): CfdiCertificateData
    {
        return new CfdiCertificateData(
            noCertificado: '00000000000000000000',
            certificado: 'TEST_CERTIFICATE',
            sello: 'TEST_SEAL',
        );
    }
}