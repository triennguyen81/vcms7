<?php
/**
 * Class VSRateEntity
 * @category Module
 * @package Favorite
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSRateEntity extends VSEntity
{
    private $__point = 0;

    public function setPoint($point = 0)
    {
        $this->__point = intval($point);

        return $this;
    }

    public function getPoint()
    {
        return $this->__point;
    }
}
