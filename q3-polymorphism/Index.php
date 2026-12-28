<?php
declare(strict_types=1);


require_once 'Payments.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . "\n";
    $totalFees += $method->getFee(200.00);
}
echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\n--- Invalid mobile money number ---\n";
try {
    $bad = new MobileMoney(Network::Telecel, "12345");
    echo checkout($bad, 200.00) . "\n";
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}
