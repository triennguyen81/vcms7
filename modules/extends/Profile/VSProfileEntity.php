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
    public function fullname() {
        return $this->getFirstName().' '.$this->getLastName();
    }
}
