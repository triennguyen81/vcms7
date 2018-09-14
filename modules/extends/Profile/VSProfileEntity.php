<?php
/**
 * Class VSProfileEntity
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSProfileEntity extends VSEntity {
    public function fullname() {
        $lang = VSLanguageBackend::getInstance();
        $fullnameString = $lang->t('profile_fullname_var', '{last_name} {first_name}');
        
        return strtr($fullnameString, [
            '{last_name}' => $this->getLastName(),
            '{first_name}' => $this->getFirstName()
        ]);
    }
}
