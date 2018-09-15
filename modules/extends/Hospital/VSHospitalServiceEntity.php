<?php
/**
 * Class VSHospitalServiceEntity
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.0
 */

require_once VS_CORE_PATH.'Article'.DS.'VSArticleEntity'.PHP_EXT;

class VSHospitalServiceEntity extends VSArticleEntity {
    public function getRealPath() {
        return 'hospital/servicedetail/'.$this->getId();
    }
}
