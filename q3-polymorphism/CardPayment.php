<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod {

    private string $cardNumber;

    public function __construct(string $cardNumber) {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string {
        return "Card Payment ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }

}