<?php
/**
 * Class VSLocationEntity
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Location 1.0
 */

class VSLocationEntity extends VSEntity {

    public function getFullAddress() {
        $address = $this->getAddress();
        $areas = VSArray::reverse($this->parents());
        foreach($areas as $area) {
            $address .= ", ".$area->getTitle();
        }

        return $address;
    }

    public function __construct() {
        parent::__construct();
    }
}
