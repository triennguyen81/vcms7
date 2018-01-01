<?php
/**
 * Class VSLocationEntity
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Location 1.0
 */

class VSLocationEntity extends VSEntity {
    /**
     * Position of a location.
     * @var VSGoogleMapPosition
     */
    private $__position = null;

    /**
     * Get position of location.
     * @return VSGoogleMapPosition
     */
    public function position() {
        return $this->__position;
    }

    /**
     * Overwrite method of VSEntity::init().
     * @param  array  $data
     * @return VSLocationEntity
     */
    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        $this->__position = VSGoogleMapPosition::create($this->getLatitude(), $this->getLongitude());

        return $this;
    }

    /**
     * Get full address of location (include areas).
     * @return string
     */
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
