<?php
declare(strict_types=1);

// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation

class Product {

    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {

    }

    final public function getSku(): string {
        return $this->sku;
    }

    final public function getPrice(): float {
        return $this->price;
    }

    public function getSummary(): string {
        return $this->name . " (" . $this->sku . ") - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void {
        $this->price = $this->price - ($this->price * $percent / 100);
    }




}