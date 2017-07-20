<?php
/**
 * Class VSUserEntity
 */

class VSUserEntity extends VSEntity
{
    public function ward() {
        $modelLocation = VSModel::getInstance()->load("Location");
        $locController = $modelLocation->getAPIController();
        return $locController->getWardName($this->getWard(), $this->getDistrict());
    }

    public function district() {
        $modelLocation = VSModel::getInstance()->load("Location");
        $locController = $modelLocation->getAPIController();
        return $locController->getDistrictName($this->getDistrict(), $this->getProvince());
    }

    public function province() {
        $modelLocation = VSModel::getInstance()->load("Location");
        $locController = $modelLocation->getAPIController();
        return $locController->getProvinceName($this->getProvince());
    }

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

    public function gender() {
        return $this->getGenderText();
    }

    public function getGenderText()
    {
        $lang = VSLanguage::loadLanguage();

        switch ($this->getGender()) {
            case 1:
                return $lang->t('user_gender_male', 'Nam');
            case 2:
                return $lang->t('user_gender_female', 'Nữ');
            case 3:
                return $lang->t('user_gender_other', 'Khác');
        }
    }

    public function name() {
        return $this->getName();
    }

    public function getName() {
        return $this->getLastName()." ".$this->getFirstName();
    }
}
