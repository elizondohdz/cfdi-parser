<?php

namespace Tests\Feature\Services\Cfdi;

use App\Factories\Cfdi\CfdiDataFactory;
use App\Services\Cfdi\CfdiService;
use DOMDocument;
use Tests\TestCase;

class CfdiJsonGenerationTest extends TestCase
{
    public function test_cfdi_can_be_generated_from_input_json(): void
    {
        $jsonPath = base_path('resources/cfdi/input/enegence.json');

        $this->assertFileExists($jsonPath);

        $data = json_decode(
            file_get_contents($jsonPath),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $factory = app(CfdiDataFactory::class);

        $cfdi = $factory->fromArray($data);

        $service = app(CfdiService::class);

        $result = $service->generate(
            cfdi: $cfdi,
            schemaPath: base_path(
                'resources/cfdi/xsd/cfdv40.xsd'
            ),
        );

        $this->assertInstanceOf(
            DOMDocument::class,
            $result['xml']
        );

        $this->assertTrue(
            $result['validation']->valid,
            implode(
                "\n",
                $result['validation']->errors
            )
        );

        $this->assertEmpty(
            $result['validation']->errors
        );

        $this->assertSame(
            'Comprobante',
            $result['xml']->documentElement->localName
        );

        $this->assertSame(
            '4.0',
            $result['xml']->documentElement
                ->getAttribute('Version')
        );
    }
}