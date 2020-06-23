<?php
/**
 * Class VSElearningClassLessonEntity
 * @category Library
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningClassLessonEntity extends VSEntity {
    private $__lesson = null;
    private $__startTime = null;
    private $__endTime = null;

    public function isStarted() {
        $this->__startTime->isEarlier(VSDateTime::create());
    }

    public function isExpired() {
        return $this->__endTime->isEarlier(VSDateTime::create());
    }

    public function endTime() {
        return $this->__endTime;
    }

    public function startTime() {
        return $this->__startTime;
    }

    public function init($data = [], $_fieldPrefix = '') {
        parent::init($data, $_fieldPrefix);

        $this->__startTime = VSDateTime::createFromFormat(
            VSDateTime::DB_DATETIME, $this->getStartTime()
        );
        $this->__endTime = VSDateTime::createFromFormat(
            VSDateTime::DB_DATETIME, $this->getEndTime()
        );

        return $this;
    }

    public function lesson() {
        return $this->__lesson;
    }

    public function addLesson(VSElearningEntity $lesson) {
        $this->__lesson = $lesson;

        return $this;
    }
}
