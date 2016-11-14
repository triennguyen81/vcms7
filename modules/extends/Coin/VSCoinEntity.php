<?php
/**
 * Class VSCoinEntity
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCoinEntity extends VSEntity {
    public function addAmount($amount = 0) {
        $balance = $this->getAmount()+intval($amount);
        $this->setAmount($balance);
    }
}
