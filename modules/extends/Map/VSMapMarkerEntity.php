<?php
/**
 * Class VSMapMarkerEntity
 * @category Module
 * @package Map
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Map 1.0
 */

class VSMapMarkerEntity extends VSEntity {
    private $__lng = 0;
    private $__lat = 0;
    private $__prefixRel = 'maps_markers_';

    public function lng($zoomLevel = 0) {
        $zoom = $zoomLevel*VSMapType::EACH_ZOOM_PERCENT;
        $lng = $this->__lng*(1+$zoom/100);

        return $lng;
    }

    public function lat($zoomLevel = 0) {
        $zoom = $zoomLevel*VSMapType::EACH_ZOOM_PERCENT;
        $lat = $this->__lat*(1+$zoom/100);

        return $lat;
    }

    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);
        if(!empty($data[$this->__prefixRel.'longitude'])) $this->__lng = $data[$this->__prefixRel.'longitude'];
        if(!empty($data[$this->__prefixRel.'latitude'])) $this->__lat = $data[$this->__prefixRel.'latitude'];

        return $this;
    }
}
