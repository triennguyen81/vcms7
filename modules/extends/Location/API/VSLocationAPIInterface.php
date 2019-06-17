<?php
/**
 * Class VSShippingInterface
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4, Location 1.0
 */
interface VSLocationAPIInterface {
    public function getAreas($parentId = 0);
    public function getProvinces();
}
