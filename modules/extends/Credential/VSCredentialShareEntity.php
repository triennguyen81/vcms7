<?php
/**
 * Class VSCredentialShareEntity
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Credential 1.0
 */

class VSCredentialShareEntity extends VSEntity {
    private $__user = null;

    public function canEdit() {
        return $this->getPermission() == VSCredentialShareType::EDIT;
    }

    public function user() {
        return $this->__user;
    }

    public function setUser(VSAdminEntity $user) {
        $this->__user = $user;
        return $this;
    }
}
