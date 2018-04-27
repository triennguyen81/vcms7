<?php
/**
 * Class VSCredentialEntity
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Credential 1.0
 */

class VSCredentialEntity extends VSEntity {
    private $__owner = null;
    private $__sharingMe = null;
    private $__requested = false;

    public function isRequested() {
        return $this->__requested;
    }

    public function setRequested() {
        $this->__requested = true;
        return $this;
    }

    public function isOwner(VSAdminEntity $user) {
        if(empty($this->__owner)) return false;

        return $this->__owner->getId() == $user->getId();
    }

    public function owner() {
        return $this->__owner;
    }

    public function setOwner(VSAdminEntity $owner) {
        $this->__owner = $owner;
        return $this;
    }

    public function isSharedToMe() {
        return null !== $this->__sharingMe;
    }

    public function sharingMe() {
        return $this->__sharingMe;
    }

    public function setNotShare() {
        $this->__sharingMe = false;
        return $this;
    }

    public function setSharingMe(VSCredentialShareEntity $share) {
        $this->__sharingMe = $share;
        return $this;
    }

    public function decodePassword() {
        return VSCredentialModel::decodePassword($this->getPassword());
    }
}
