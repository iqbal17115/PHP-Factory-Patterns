<?php
namespace AbstractFactoryPattern\Products;

class NagadRefund implements Refund {
    public function refund($amount) {
        return "Refunding $amount via Nagad";
    }
}
