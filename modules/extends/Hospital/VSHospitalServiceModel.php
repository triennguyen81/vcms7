<?php
/**
 * Class VSHospitalServiceModel
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

require_once VS_CORE_PATH.'Article'.DS.'VSArticleModel'.PHP_EXT;

class VSHospitalServiceModel extends VSArticleModel {
    protected $_useCategory = true;
}
