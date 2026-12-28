<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}