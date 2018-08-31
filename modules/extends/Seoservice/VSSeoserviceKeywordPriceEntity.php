<?php
/**
 * Class VSSeoserviceKeywordPriceEntity
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSeoserviceKeywordPriceEntity extends VSEntity {
    private $__keyword = null;
    private $__website = null;

    const MAINTAIN_SCALE = 0.15; // Maintain price scale from standard price
    const POSITION_SCALE = array(
        10 => 1,
        9 => 1.1,
        8 => 1.2,
        7 => 1.3,
        6 => 1.5,
        5 => 1.8,
        4 => 2.2,
        3 => 2.7,
        2 => 3.3,
        1 => 4,
        0 => 5
    );

    public function maintainPrice($position = 10) {
        if($position > 10) return false;
        if(null === self::POSITION_SCALE[$position]) return false;

        return self::POSITION_SCALE[$position]*$this->getPrice()*self::MAINTAIN_SCALE;
    }

    /**
     * Get keyword price at specified position
     * @param  integer $position [description]
     * @return [type]            [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function priceAtPosition($position = 10) {
        if($position > 10) return false;
        if(null === self::POSITION_SCALE[$position]) return false;

        $currentPosition = $this->getPosition();
        // If position equal or greater than current position, return 0
        if($position >= $currentPosition) return 0;

        if($currentPosition <= 10)
            return $this->getPrice()*(self::POSITION_SCALE[$position]-self::POSITION_SCALE[$currentPosition]);

        return $this->getPositionPrice()+(self::POSITION_SCALE[$position]-1)*$this->getPrice();
    }

    public function website() {
        return $this->__website;
    }
    
    public function setWebsite(VSEntity $website) {
        $this->__website = $website;
        return $this;
    }

    public function keyword() {
        return $this->__keyword;
    }

    public function setKeyword(VSEntity $keyword) {
        $this->__keyword = $keyword;
    }
}
