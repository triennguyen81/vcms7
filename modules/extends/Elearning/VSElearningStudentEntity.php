<?php
/**
 * Class VSElearngStudentEntity
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMs 7.5.2
 */

class VSElearningStudentEntity extends VSUserEntity {
    private $__classLimitTime = null;

    public function isExpired() {
        return $this->__classLimitTime->isEarlier(VSDateTime::create());
    }
    
    public function classLimitTime() {
        return $this->__classLimitTime;
    }

    public function init($data = [], $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        $this->__classLimitTime = VSDateTime::createFromFormat(
            VSDateTime::DB_DATETIME, $this->getClassesLimitTime()
        );

        return $this;
    }
}
