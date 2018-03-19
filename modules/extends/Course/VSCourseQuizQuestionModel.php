<?php
/**
 * Class VSCourseQuizQuestionModel
 * @category Module
 * @package Course Quiz Question
 * @author Thịnh Ngô <thinh.nlh@vietsol.net>
 * @copyright 2018
 * @version 1.0.0
 * @since VCMS 7.0, Course Quiz Question 1.0
 */

class VSCourseQuizQuestionModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'course_quiz_questions';
    protected $_primaryKey  = 'course_quiz_questions_id';
    protected $_fieldPrefix = 'course_quiz_questions_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __fieldLectureId()
    {
        return $this->_fieldPrefix . 'lecture_id';
    }

    /**
     * get all courses in table
     * @param  boolean $getDisabled just get any courses with status=1 if false, otherwise get all
     * @return array array object course entity
     */
    public function getAll($lectureId, $getDisabled = true)
    {
        $where = [$this->__fieldLectureId() => $lectureId];

        if (!$getDisabled) {
            $where[$this->_fieldPrefix . 'status'] = 1;
        }

        $list      = $this->get([], $where);
        $questions = $this->parseEntities($list);

        $answerModel = VSModel::load($this, 'QuizAnswer');
        $answerModel->loadForQuestions($questions);

        return $questions;

    }
}
