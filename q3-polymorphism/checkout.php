<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once "PaymentMethod.php";

function checkout(PaymentMethod $method, float $amount): string {

    $name = $method->getName();

    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2) .
           " | Method: " . $name .
           " | Fee: GHS " . number_format($fee, 2) .
           " | Total: GHS " . number_format($total, 2);
}