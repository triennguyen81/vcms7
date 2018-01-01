<?php
/**
 * Class VSCoinEntity
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCoinEntity extends VSEntity {
    private $__coinToValue = null;
    private $__valueToCoin = null;

    public function coinToValue($promotion = null) {
        if($this->__coinToValue !== null) return $this->__coinToValue;

        $this->__coinToValue = intval(VSSetting::s('coin_to_value','5'));
        if($promotion instanceof VSPromotionEntity
        && $promotion->getType() == VSPromotionType::USE_COIN) {
            if($promotion->getValueType() == VSPromotionValueType::FIXED) {
                $this->__coinToValue += $promotion->getValue();
            }
            else {
                $this->__coinToValue = $this->__coinToValue*$promotion->getValue()/100;
            }
        }

        return $this->__coinToValue;
    }
    /**
     * Add coin amount to account.
     * @param  integer $amount
     */
    public function addAmount($amount = 0) {
        $balance = $this->getAmount()+intval($amount);
        $this->setAmount($balance);
    }
}
