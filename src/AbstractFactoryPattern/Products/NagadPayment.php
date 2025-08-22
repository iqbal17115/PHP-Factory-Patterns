<?php
namespace AbstractFactoryPattern\Products;

class NagadPayment implements Payment {
    public function pay($amount) {
        return "Paying $amount via Nagad";
    }
}
