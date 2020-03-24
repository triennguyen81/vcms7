<?php

class VSReviewEntity extends VSEntity {
    public function fullname() {
        $lang = VSLanguage::currentApp();
        $fullnameString = $lang->t('profile_fullname_var', '{last_name} {first_name}');

        return strtr($fullnameString, [
            '{last_name}' => $this->getLastName(),
            '{first_name}' => $this->getFirstName()
        ]);
    }
}