<?php
/**
 * Class VSElearningBackendController
 * @category Module
 * @package CourseQa
 * @author BabyWolf
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCourseAnswerModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'course_answers';
    protected $_primaryKey     = 'course_answers_id';
    protected $_fieldPrefix    = 'course_answers_';

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __fieldQuestionId()
    {
        return $this->_fieldPrefix . 'question_id';
    }

    public function getAll($questionId = 0)
    {
        $questionId = intval($questionId);

        if (empty($questionId)) {
            return null;
        }

        $list = $this->get([], [$this->__fieldQuestionId() => $questionId]);

        return $this->parseEntities($list);
    }

}
