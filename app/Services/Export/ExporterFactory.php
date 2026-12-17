<?php

namespace App\Services\Export;

class ExporterFactory
{
    /**
     * Create appropriate Exporter object based on requested format (Polymorphism & Factory)
     */
    public static function make(string $format, $data): BaseExporter
    {
        switch ($format) {
            case 'excel':
                return new ExcelExporter($data);
            case 'csv':
            default:
                return new CsvExporter($data);
        }
    }
}
