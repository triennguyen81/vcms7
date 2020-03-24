<?php
/**
 * Class VSMarketplaceEntity
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMarketplaceEntity extends VSEntity
{
    private $__address = null;
    
    public function address() {
        return $this->__address;
    }

    public function setAddress($address = null) {
        $this->__address = $address;
        return $this;
    }

    public function isActive() {
        return $this->getStatus() != 0 && $this->getStatus() < 40;
    }
}
