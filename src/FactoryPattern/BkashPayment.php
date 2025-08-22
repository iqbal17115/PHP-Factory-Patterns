<?php
namespace FactoryPattern;
use FactoryPattern\Interfaces\PaymentGateway;

class BkashPayment implements PaymentGateway
{
    public function pay($amount)
    {
        return "Paying $amount via bKash";
    }
}
