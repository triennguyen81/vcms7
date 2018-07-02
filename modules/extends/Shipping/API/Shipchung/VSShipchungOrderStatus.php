<?php

class VSShipchungOrderStatus {
    const DELIVERING = 17;
    const DELIVERED = 19;
    const CANCEL = 22;

    const ORDER_STATUS = array(
        self::DELIVERING => VSOrderStatus::DELIVERY,
        self::DELIVERED => VSOrderStatus::FINISHED,
        self::CANCEL => VSOrderStatus::CANCELED
    );
}
