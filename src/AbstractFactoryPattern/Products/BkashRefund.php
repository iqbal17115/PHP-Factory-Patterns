<?php
namespace AbstractFactoryPattern\Products;

class BkashRefund implements Refund {
    public function refund($amount) {
        return "Refunding $amount via bKash";
    }
}
