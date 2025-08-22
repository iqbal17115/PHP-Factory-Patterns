<?php

namespace AbstractFactoryPattern\Factories;

use AbstractFactoryPattern\Products\Payment;
use AbstractFactoryPattern\Products\Refund;

interface PaymentGatewayFactory
{
    public function createPayment(): Payment;
    public function createRefund(): Refund;
}
