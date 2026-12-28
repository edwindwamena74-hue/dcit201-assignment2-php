<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation


interface PaymentMethod {

    public function getName(): string;

    public function getFee(float $amount): float;

}