<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once "Exportable.php";

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }

    $content = $e->export($rows);

    $extension = $e->getFileExtension();

    $filePath = "output/" . $basename . "." . $extension;

    file_put_contents($filePath, $content);

    return $filePath;
}