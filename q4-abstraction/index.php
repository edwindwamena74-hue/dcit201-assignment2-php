<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once "Exportable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$rows = [
    ["Name" => "John", "Course" => "DCIT201", "Score" => 85],
    ["Name" => "Mary", "Course" => "STAT112", "Score" => 90],
    ["Name" => "Peter", "Course" => "MATH223", "Score" => 78]
];


$csvExporter = new CsvExporter("Student Scores", "2026-12-28");
$markdownExporter = new MarkdownExporter("Student Scores", "2026-12-28");


echo "CSV REPORT\n";
echo $csvExporter->export($rows);
echo "\n";


echo "MARKDOWN REPORT\n";
echo $markdownExporter->export($rows);
echo "\n";


$csvPath = saveReport($csvExporter, $rows, "student_scores");
$markdownPath = saveReport($markdownExporter, $rows, "student_scores");

echo "SAVED FILES\n";
echo $csvPath . "\n";
echo $markdownPath . "\n";


echo "\nABSTRACT CLASS TEST\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}