<?php
/**
 * Class VSCourseQuizQuestionEntity
 * @category Module
 * @package Course
 * @author [Thịnh Ngô] <thinh.nlh@vietsol.net>
 * @copyright 2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Course 1.0
 */
class VSCourseQuizQuestionEntity extends VSEntity
{
    private $__anwsers = [];

    public function addAnswer(VSEntity $answer)
    {
        $this->__anwsers[$answer->getId()] = $answer;
    }

    public function getAnswers()
    {
        return $this->__anwsers;
    }
}
