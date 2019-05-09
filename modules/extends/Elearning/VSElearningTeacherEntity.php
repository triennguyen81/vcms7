<?php
/**
 * Class VSElearningTeacherEntity
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningTeacherEntity extends VSEntity {
    private $__user = null;

    public function user() {
        return $this->__user;
    }
    
    public function addUser(VSUserEntity $user) {
        $this->__user = $user;

        return $this;
    }
}
