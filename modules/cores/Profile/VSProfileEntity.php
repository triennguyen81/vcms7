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
    private $__languages = [];
    private $__links = [];

    public function links():array {
        return $this->__links;
    }

    public function addLink($link) {
        $this->__links[$link->getId()] = $link;
        
        return $this;
    }

    public function setLinks($links = []):self {
        $this->__links = $links;

        return $this;
    }

    public function languages() {
        return $this->__languages;
    }
    
    public function hasLanguage(VSLanguageEntity $language) {
        return isset($this->__languages[$language->getId()]);
    }

    public function addLanguages($languages = []) {
        $this->__languages = $languages;

        return $this;
    }

    public function fullname() {
        $lang = VSLanguageBackend::getInstance();
        $fullnameString = $lang->t('profile_fullname_var', '{last_name} {first_name}');

        return strtr($fullnameString, [
            '{last_name}' => $this->getLastName(),
            '{first_name}' => $this->getFirstName()
        ]);
    }
}
