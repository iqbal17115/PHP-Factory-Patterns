<?php
namespace FactoryPattern;

use FactoryPattern\Interfaces\PaymentGateway;

class RocketPayment implements PaymentGateway {
    public function pay($amount) {
        return "Paying $amount via Rocket";
    }
}
