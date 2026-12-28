<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |\n";

        $separator = "|";
        foreach ($columns as $column) {
            $separator .= " --- |";
        }

        return $header . $separator . "\n";
    }

    public function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}