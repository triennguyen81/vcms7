<?php
/**
 * Class VSUserReceiverEntity
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSUserReceiverEntity extends VSEntity
{
    public function getGenderText()
    {
        if (defined('VS_ADMIN')) {
            $langModel = VSLanguageBackend::getInstance();
        } else {
            $langModel = VSLanguagePublic::getInstance();
        }

        switch ($this->getGender()) {
            case 1:
                return $langModel->t('user_gender_male', 'Nam');
            case 2:
                return $langModel->t('user_gender_female', 'Nữ');
            case 3:
                return $langModel->t('user_gender_other', 'Khác');
        }
    }

    public function getName() {
        return $this->getLastName()." ".$this->getFirstName();
    }
}
