<?php
/**
 * Class VSHospitalAuthEntity
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1
 */

class VSHospitalAuthEntity extends VSEntity {
    public function init($data = [], $fieldPrefix = '') {
        if(!empty($data['auth_code'])) $data['code'] = $data['auth_code'];

        parent::init($data, $fieldPrefix);
        return $this;
    }
}
