<?php
namespace AbstractFactoryPattern\Factories;

use AbstractFactoryPattern\Products\NagadPayment;
use AbstractFactoryPattern\Products\NagadRefund;
use AbstractFactoryPattern\Products\Payment;
use AbstractFactoryPattern\Products\Refund;

class NagadFactory implements PaymentGatewayFactory {
    public function createPayment(): Payment {
        return new NagadPayment();
    }
    public function createRefund(): Refund {
        return new NagadRefund();
    }
}
