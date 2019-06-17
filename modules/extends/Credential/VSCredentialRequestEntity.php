<?php
/**
 * Class VSCredentialRequestEntity
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @since VCMS 7.5, Credential 1.1
 */

class VSCredentialRequestEntity extends VSEntity {
    private $__credential = null;
    private $__requester = null;

    public function hasSetCredential() {
        return null !== $this->__credential;
    }

    public function credential() {
        return $this->__credential;
    }

    public function setCredential(VSCredentialEntity $credential) {
        $this->__credential = $credential;
        return $this;
    }

    public function hasSetRequester() {
        return null !== $this->__requester;
    }

    public function requester() {
        return $this->__requester;
    }

    public function setRequester(VSAdminEntity $requester) {
        $this->__requester = $requester;
        return $this;
    }
}
