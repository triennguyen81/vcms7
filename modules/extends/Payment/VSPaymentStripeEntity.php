<?php

class VSPaymentStripeEntity extends VSEntity {
    private $__cards = [];

    public function cards() {
        return $this->__cards;
    }
    
    public function addCards($cards = []) {
        $this->__cards = $cards;
        
        return $this;
    }
}