<?php

namespace App\Services\Export;

/**
 * KONSEP OOP:
 * 1. PEWARISAN (Inheritance): Mewarisi semua properti dan method dari BaseExporter.
 * 2. POLIMORFISME (Polymorphism): Mengimplementasikan (override) method abstrak getDelimiter() 
 *    dan getExtension() sesuai kebutuhan spesifik format CSV.
 */
class CsvExporter extends BaseExporter
{
    protected function getDelimiter(): string
    {
        // Standar CSV menggunakan koma
        return ',';
    }

    protected function getExtension(): string
    {
        return '.csv';
    }
}
