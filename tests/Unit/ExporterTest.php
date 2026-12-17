<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\Export\ExporterFactory;
use App\Services\Export\CsvExporter;
use App\Services\Export\ExcelExporter;
use Illuminate\Support\Collection;

class ExporterTest extends TestCase
{
    /**
     * Test ExporterFactory creates correct instances.
     */
    public function test_exporter_factory_creates_correct_instances()
    {
        $dummyData = new Collection([]);
        
        $csvExporter = ExporterFactory::make('csv', $dummyData);
        $excelExporter = ExporterFactory::make('excel', $dummyData);

        $this->assertInstanceOf(CsvExporter::class, $csvExporter);
        $this->assertInstanceOf(ExcelExporter::class, $excelExporter);
    }
}
