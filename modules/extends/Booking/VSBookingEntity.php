<?php
/**
 * Class VSBookingEntity
 * @category Module
 * @package Booking
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Booking 1.0
 */

class VSBookingEntity extends VSEntity {
    private $__date = null;

    public function date() {
        return $this->__date;
    }

    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        try {
            $this->__date = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getTime());
        }
        catch(Exception $e) {}

        return $this;
    }
}
