<?php

namespace FactoryPattern\Interfaces;

interface PaymentGateway
{
    public function pay($amount);
}
