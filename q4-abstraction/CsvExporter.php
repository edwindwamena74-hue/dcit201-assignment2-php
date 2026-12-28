<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    public function formatRow(array $row): string
    {
        return implode(",", $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}