<?php
/**
 * Class VSCoinLogEntity
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCoinLogEntity extends VSEntity {
    private $__order = null;

    public function order() {
        return $this->__order;
    }
    public function setOrder(VSOrderEntity $order) {
        $this->__order = $order;
    }
}
