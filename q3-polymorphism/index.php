<?php
declare(strict_types=1);
//Asamaoah Kingsley Ofosu 22468576 Question 3
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';


function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}


//Method to Create payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];


//Method to Checkout testing
echo "CHECKOUT PAYMENTS\n\n";

$totalFees = 0;

foreach ($payments as $payment) {

    echo checkout($payment, 200.00) . "\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2);


//Method to Invalid mobile money testing
echo "\n\nINVALID PHONE NUMBER TEST\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

    echo "Payment accepted.";

} catch (InvalidArgumentException $e) {

    echo "Rejected: " . $e->getMessage();
}

echo "\n";