<?php
namespace AbstractFactoryPattern\Products;

class BkashPayment implements Payment {
    public function pay($amount) {
        return "Paying $amount via bKash";
    }
}
