<?php
/**
 * Class VSCourseQuizAnswerModel
 * @category Module
 * @package Course Quiz Answer
 * @author Thịnh Ngô <thinh.nlh@vietsol.net>
 * @copyright 2018
 * @version 1.0.0
 * @since VCMS 7.0, Course Quiz Answer 1.0
 */

class VSCourseQuizAnswerModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'course_quiz_answers';
    protected $_primaryKey  = 'course_quiz_answers_id';
    protected $_fieldPrefix = 'course_quiz_answers_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __fieldQuestionId()
    {
        return $this->_fieldPrefix . 'question_id';
    }

    /**
     * get all courses in table
     * @param  boolean $getDisabled just get any courses with status=1 if false, otherwise get all
     * @return array array object course entity
     */
    public function getAll($getDisabled = true)
    {
        $elements = [
            'paging' => true,
            'order'  => $this->_primaryKey . ' DESC',
        ];
        $list  = $this->getPagingData($elements);
        $quizs = $this->parseEntities($list);

        $QuizAnswerModel = VSModel::load($this, 'QuizQuestion');
        $QuestionIds     = array();

        foreach ($quizs as $quiz) {
            $QuestionIds[] = $quiz->getQuestionId();
        }

        $questions = $QuizAnswerModel->getByIds($QuestionIds);

        foreach ($quizs as $quiz) {
            $quiz->addQuestion($questions[$quiz->getQuestionId()]);
        }
        return $quizs;
    }

    public function loadForQuestions($questions = [])
    {
        $sql = 'SELECT * FROM `' . $this->_tableName . '` ' .
        'WHERE ' . $this->__fieldQuestionId() . ' IN (' . VSString::implode(',', VSArray::keys($questions)) . ')';
        $list = $this->query($sql);

        $answers = $this->parseEntities($list);

        foreach ($answers as $answer) {
            if (isset($questions[$answer->getQuestionId()])) {
                $questions[$answer->getQuestionId()]->addAnswer($answer);
            }
        }
    }

    public function setResult($answerId)
    {
        $answer = $this->getItem($answerId);
        $this->update([$this->_fieldPrefix . 'result' => 0], [$this->_fieldPrefix . 'question_id' => $answer->getQuestionId()]);
        $this->update([$this->_fieldPrefix . 'result' => 1], [$this->_primaryKey => $answer->getId()]);
    }
}
