<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use AbstractFactoryPattern\Factories\BkashFactory;
use AbstractFactoryPattern\Factories\NagadFactory;
use AbstractFactoryPattern\Factories\PaymentGatewayFactory;

function clientCode(PaymentGatewayFactory $factory) {
    $payment = $factory->createPayment();
    $refund = $factory->createRefund();

    echo $payment->pay(500) . PHP_EOL;
    echo $refund->refund(200) . PHP_EOL;
}

echo "=== Bkash Family ===" . PHP_EOL;
clientCode(new BkashFactory());

echo PHP_EOL . "=== Nagad Family ===" . PHP_EOL;
clientCode(new NagadFactory());
