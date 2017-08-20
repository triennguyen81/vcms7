<?php
/**
 * Class VSAccountingEntity
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Accounting 1.0
 */

class VSAccountingEntity extends VSEntity {
    private $__currency = null;
    private $__owner = null;

    public function owner() {
        return $this->__owner;
    }

    public function setOwner(VSAdminEntity $owner) {
        $this->__owner = $owner;
    }

    public function currency() {
        return $this->__currency;
    }

    public function setCurrency(VSCurrencyEntity $currency) {
        $this->__currency = $currency;
    }
}
