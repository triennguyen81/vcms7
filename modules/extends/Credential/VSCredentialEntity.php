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
    public function decodePassword() {
        return VSCredentialModel::decodePassword($this->getPassword());
    }
}
