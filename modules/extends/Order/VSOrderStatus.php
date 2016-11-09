<?php

class VSOrderStatus {
    const CHECKING_OUT = 0; // Checking out
    const PENDING_COD = 1; // Pending, charge on delivery
    const PENDING_PAID = 2; // Pending, paid
    const DELIVERY = 3; // On delivery
    const RECEIVED = 4;
    const FINISHED = 5;
    const CANCELED = 9;
}

class VSPaymentType {
    const COD = 0;
    const ONEPAY_LOCAL = 1;
    const ONEPAY_INTL = 2;
}
