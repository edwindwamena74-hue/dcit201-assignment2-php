<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}