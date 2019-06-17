<?php

interface VSShippingEntityInterface {
    public function fee($cartTotal = 0);
    public function mappingData();
}
