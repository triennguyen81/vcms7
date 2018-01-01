<?php
/**
 * Class VSGoogleMapDistance
 * @category Library
 * @package Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSGoogleMapDistance {
    const KM_DEGREE = 111.13384; // 1 degree = 111.13384 km, based on the average diameter of the Earth (12,735 km)
    const MI_DIGREE = 69.05482; // 1 degree = 69.05482 miles, based on the average diameter of the Earth (7,913.1 miles)
    const NMI_DEGREE = 59.97662; // 1 degree = 59.97662 nautic miles, based on the average diameter of the Earth (6,876.3 nautical miles)

    private $__fromPosition = null;
    private $__toPosition = null;

    private $__degrees = null;

    private $__km = null;
    private $__mi = null;
    private $__nmi = null;

    public function toKm($decimals = 2) {
        if(null !== $this->__km) return round($this->__km, $decimals);

        $degrees = $this->getDegrees();
        $this->__km = $degrees*self::KM_DEGREE;

        return round($this->__km, $decimals);
    }

    public function getDegrees() {
        if(null === $this->__degrees) {
            // Calculate the distance in degrees
            $this->__degrees = rad2deg(acos(
                (sin(deg2rad($this->__fromPosition->getLatitude()))*sin(deg2rad($this->__toPosition->getLatitude())))
                +(cos(deg2rad($this->__fromPosition->getLatitude()))*cos(deg2rad($this->__toPosition->getLatitude()))
                *cos(deg2rad($this->__fromPosition->getLongitude()-$this->__toPosition->getLongitude())))));
        }

        return $this->__degrees;
    }

    public static function create(VSGoogleMapPosition $from, VSGoogleMapPosition $to) {
        return new self($from, $to);
    }

    public function __construct(VSGoogleMapPosition $from, VSGoogleMapPosition $to) {
        $this->__fromPosition = $from;
        $this->__toPosition = $to;
    }
}
