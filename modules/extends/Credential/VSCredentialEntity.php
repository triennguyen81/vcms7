<?php
/**
 * Class VSCredentialEntity
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Credential 1.0
 */

class VSCredentialEntity extends VSEntity {
    private $__sharingMe = null;

    public function isShared() {
        return null !== $this->__sharingMe;
    }
    
    public function sharingMe() {
        return $this->__sharingMe;
    }

    public function addSharingMe(VSCredentialShareEntity $share) {
        $this->__sharingMe = $share;
    }

    public function decodePassword() {
        return VSCredentialModel::decodePassword($this->getPassword());
    }
}
