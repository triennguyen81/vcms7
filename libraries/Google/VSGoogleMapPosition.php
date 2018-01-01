<?php
/**
 * Class VSGoogleMapPosition
 * @category Library
 * @package Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSGoogleMapPosition {
    private $__latitude = 0;
    private $__longitude = 0;

    public function toArray() {
        return array(
            'latitude' => $this->__latitude,
            'longitude' => $this->__longitude
        );
    }

    public function getLongitude() {
        return $this->__longitude;
    }

    public function getLatitude() {
        return $this->__latitude;
    }

    public static function create($latitude = 0, $longitude = 0) {
        return new self($latitude, $longitude);
    }

    public function __construct($latitude = 0, $longitude = 0) {
        $this->__latitude = $latitude;
        $this->__longitude = $longitude;
    }
}
