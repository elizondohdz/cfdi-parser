<?php

namespace App\Console\Commands;

use App\Data\Cfdi\CfdiDataFactory;
use App\Services\Cfdi\CfdiService;
use Illuminate\Console\Command;
use RuntimeException;

class GenerateCfdiCommand extends Command
{
    protected $signature = 'cfdi:generate
                            {--input=resources/cfdi/input/cfdi.json : JSON input file}
                            {--output=storage/app/cfdi/generated/cfdi.xml : Generated XML file}';

    protected $description = 'Generate and validate a CFDI 4.0 XML';

    public function handle(CfdiService $service): int
    {
        $inputPath = base_path($this->option('input'));
        $outputPath = base_path($this->option('output'));
        $schemaPath = base_path('resources/cfdi/xsd/cfdv40.xsd');

        if (! file_exists($inputPath)) {
            $this->error("Input JSON not found: {$inputPath}");

            return self::FAILURE;
        }

        if (! file_exists($schemaPath)) {
            $this->error("CFDI XSD schema not found: {$schemaPath}");

            return self::FAILURE;
        }

        try {
            $data = json_decode(
                file_get_contents($inputPath),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $cfdi = CfdiDataFactory::fromArray($data);

            $generatedPath = $service->generateFile(
                cfdi: $cfdi,
                schemaPath: $schemaPath,
                outputPath: $outputPath,
            );

            $this->info('CFDI generated successfully.');
            $this->line("XML: {$generatedPath}");

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

        foreach ($exception->errors as $error) {
            $this->line(" - {$error}");
        }
    
        return self::FAILURE;
        }
    }
}
