<?php

namespace FactoryPattern;

use Exception;
use FactoryPattern\Interfaces\PaymentGateway;

class PaymentFactory
{
    public function createPayment($method): PaymentGateway
    {
        return match ($method) {
            'bkash' => new BkashPayment(),
            'nagad' => new NagadPayment(),
            'rocket' => new RocketPayment(),
            default => throw new Exception("Invalid Payment Method"),
        };
    }
}
