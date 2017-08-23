<?php
/**
 * Class VSPosSaleEntity
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosSaleEntity extends VSEntity {
    private $__order = null;

    public function order() {
        return $this->__order;
    }
    
    public function setOrder(VSOrderEntity $order) {
        $this->__order = $order;
    }
}
