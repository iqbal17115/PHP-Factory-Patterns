<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../vendor/autoload.php';


use FactoryPattern\PaymentFactory;


$factory = new PaymentFactory();

$payment1 = $factory->createPayment('bkash');
echo $payment1->pay(500) . PHP_EOL;

$payment2 = $factory->createPayment('nagad');
echo $payment2->pay(1000) . PHP_EOL;

$payment3 = $factory->createPayment('rocket');
echo $payment3->pay(1500) . PHP_EOL;
