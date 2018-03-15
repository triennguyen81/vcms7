<?php
/**
 * Class VSElearningBackendController
 * @category Module
 * @package CourseQa
 * @author BabyWolf
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCourseQuestionModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'course_questions';
    protected $_primaryKey     = 'course_questions_id';
    protected $_fieldPrefix    = 'course_questions_';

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

    private function __fieldCourseId()
    {
        return $this->_fieldPrefix . 'course_id';
    }

    public function getAll($courseId)
    {
        $courseId = intval($courseId);

        if (empty($courseId)) {
            return null;
        }

        $list = $this->get([], [$this->__fieldCourseId() => $courseId]);

        return $this->parseEntities($list);
    }

    public function edit($questionId = 0, $data = array())
    {
        parent::edit($questionId, $data);
        return $questionId;
    }
}
