<?php
/**
 * Class VSShippingInterface
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
interface VSLocationInterface {
    public function getAreas($areaId = 0, $customVar = null);
    public function getProvinces();
}
