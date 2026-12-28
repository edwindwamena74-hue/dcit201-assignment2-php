<?php
declare(strict_types=1);
// Name: [Edwin Kwabena Dwamena]
// Student ID: [22454783]
// Question 1: Encapsulation
require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";


$mobileMoney = new MobileMoney(Network::MTN, "0241234567");

$card = new CardPayment("1234567890123456");

$cash = new CashPayment();

$bankTransfer = new BankTransfer("GCB Bank");


$payments = [
    $mobileMoney,
    $card,
    $cash,
    $bankTransfer
];


$totalFees = 0.0;


echo "CHECKOUT RESULTS\n";

foreach ($payments as $payment) {

    echo checkout($payment, 200.00) . "\n";

    $totalFees += $payment->getFee(200.00);
}


echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";


echo "\nINVALID PHONE NUMBER TEST\n";

try {

    $invalidPayment = new MobileMoney(Network::MTN, "12345");

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage() . "\n";

}