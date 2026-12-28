<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract public function formatHeader(array $columns): string;

    abstract public function formatRow(array $row): string;


    public function formatFooter(int $count): string
{
    return "Total records: " . $count . "\n" . $this->stamp($this->date);

}
final public function export(array $rows): string
{
    $columns = array_keys($rows[0] ?? []);

    $output = $this->title . "\n";

    $output .= $this->formatHeader($columns);

    foreach ($rows as $row) {
        $output .= $this->formatRow($row);
    }

    $output .= $this->formatFooter(count($rows));

    return $output;
}


}
