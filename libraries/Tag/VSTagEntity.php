<?php
/**
 * Class VSTagEntity
 * @category Library
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSTagEntity extends VSEntity {
    protected $_quantity = 0;
    protected $_size = 0;

    public function size() {
        return $this->_size;
    }

    public function setSize($size = 0) {
        $this->_size = intval($size);
    }

    public function quantity() {
        return $this->_quantity;
    }

    public function setQuantity($quantity = 0) {
        $this->_quantity = intval($quantity);
    }

    public function init($data = array(), $fieldPrefix = "") {
        parent::init($data, $fieldPrefix);
        if(isset($data['quantity'])) {
            $this->setQuantity($data['quantity']);
        }

        return $this;
    }
}
