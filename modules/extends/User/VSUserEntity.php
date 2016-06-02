<?php
/**
 * Class VSUserEntity
 */

class VSUserEntity extends VSEntity
{

    public function __construct()
    {
    }

    public function getBirthdayDate()
    {
        return date(VSSetting::s('global_date_format_' . VSLanguageBackend::getInstance()->getContentLanguage()->getCode(), 'd/m/Y'), strtotime($this->getBirthday()));
    }

    public function getGenderText()
    {
        $langModel = VSLanguageBackend::getInstance();

        switch ($this->getGender()) {
            case 1:
                return $langModel->t('global_gender_male', 'Nam');
            case 2:
                return $langModel->t('global_gender_female', 'Nữ');
            case 3:
                return $langModel->t('global_gender_other', 'Khác');
        }
    }
}
