<?php
/**
 * Class VSMapEntity
 * @category Module
 * @package Map
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Map 1.0
 */

class VSMapEntity extends VSEntity {
    private $__markers = array();

    public function markers() {
        return $this->__markers;
    }

    public function addMarkers($markers = array()) {
        $this->__markers += $markers;

        return $this;
    }
}
