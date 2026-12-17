<?php

namespace App\Services\Export;

/**
 * KONSEP OOP:
 * 1. PEWARISAN (Inheritance): Mewarisi semua properti dan method dari BaseExporter.
 * 2. POLIMORFISME (Polymorphism): Mengimplementasikan (override) method abstrak getDelimiter() 
 *    dan getExtension() sesuai format Excel CSV.
 */
class ExcelExporter extends BaseExporter
{
    protected function getDelimiter(): string
    {
        // Excel-compatible CSV di region Indonesia/Eropa menggunakan titik koma (;)
        return ';';
    }

    protected function getExtension(): string
    {
        return '.xlsx.csv';
    }
}
