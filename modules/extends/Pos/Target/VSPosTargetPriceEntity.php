<?php
/**
 * Class VSPosTargetPriceEntity
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosTargetPriceEntity extends VSEntity {
    protected $_time = null;

    public function time() {
        return $this->_time;
    }

    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        if(!empty($this->getCreatedAt())) {
            $this->_time = VSDateTime::createFromFormat('Y-m-d H:i:s', $this->getCreatedAt());
        }

        return $this;
    }
}
