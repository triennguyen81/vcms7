<?php
/**
 * Class VSShippingEntity
 * @category Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Shipping 1.0
 */

require_once VS_EXTEND_PATH.'Product'.DS.'VSProductEntity'.PHP_EXT;

class VSShippingEntity extends VSProductEntity {
    /**
     * Get shipping fee.
     * @param  integer $cartTotal - Cart total to calculate fee.
     * @return float
     */
     public function fee($cartTotal = 0) {
         $fee = $this->sellPrice();
         foreach($this->tierPrices() as $price) {
             if($cartTotal >= $price->getQuantity()) {
                 $fee = $price->getPrice();
             }
         }

         return $fee;
     }
}
