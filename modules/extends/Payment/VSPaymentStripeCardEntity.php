<?php

class VSPaymentStripeCardEntity extends VSEntity {
    public function isDefault() {
        return $this->getIsDefault() == 1;
    }
}