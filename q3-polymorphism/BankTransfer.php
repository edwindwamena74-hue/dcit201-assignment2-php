<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once "PaymentMethod.php";

class BankTransfer implements PaymentMethod {

    private string $bankName;

    public function __construct(string $bankName) {
        $this->bankName = $bankName;
    }

    public function getName(): string {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float {
        return 3.50;
    }

}