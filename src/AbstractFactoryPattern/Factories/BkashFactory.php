<?php
namespace AbstractFactoryPattern\Factories;

use AbstractFactoryPattern\Products\BkashPayment;
use AbstractFactoryPattern\Products\BkashRefund;
use AbstractFactoryPattern\Products\Payment;
use AbstractFactoryPattern\Products\Refund;

class BkashFactory implements PaymentGatewayFactory {
    public function createPayment(): Payment {
        return new BkashPayment();
    }
    public function createRefund(): Refund {
        return new BkashRefund();
    }
}
