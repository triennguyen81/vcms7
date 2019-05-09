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

    public function lesson() {
        return $this->__lesson;
    }
    
    public function addLesson(VSElearningEntity $lesson) {
        $this->__lesson = $lesson;

        return $this;
    }
}
