<?php
namespace FactoryPattern;

use FactoryPattern\Interfaces\PaymentGateway;

class NagadPayment implements PaymentGateway {
    public function pay($amount) {
        return "Paying $amount via Nagad";
    }
}
