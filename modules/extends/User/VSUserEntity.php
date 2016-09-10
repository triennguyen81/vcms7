<?php
/**
 * Class VSUserEntity
 */

class VSUserEntity extends VSEntity
{

    public function __construct()
    {
    }

    public function getBornDay()
    {
        if (empty($this->getBirthday())) {
            return '';
        }

        return date('d', strtotime($this->getBirthday()));
    }

    public function getBornMonth()
    {
        if (empty($this->getBirthday())) {
            return '';
        }

        return date('m', strtotime($this->getBirthday()));
    }

    public function getBornYear()
    {
        if (empty($this->getBirthday())) {
            return '';
        }

        return date('Y', strtotime($this->getBirthday()));
    }

    public function getBirthdayDate()
    {
        return date(VSSetting::s('global_date_format_' . VSLanguageBackend::getInstance()->getContentLanguage()->getCode(), 'd/m/Y'), strtotime($this->getBirthday()));
    }

    public function getRegisterDate()
    {
        return date(VSSetting::s('global_date_time_format_' . VSLanguageBackend::getInstance()->getContentLanguage()->getCode(), 'd/m/Y H:i:s'), strtotime($this->getCreatedAt()));
    }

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
