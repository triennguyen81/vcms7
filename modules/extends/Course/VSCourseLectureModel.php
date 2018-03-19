<?php
/**
 * Class VSCourseLectureModel
 * @category Module
 * @package Course
 * @author Tai Nguyen <tai.nn>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCourseLectureModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'course_lectures';
    protected $_primaryKey  = 'course_lectures_id';
    protected $_fieldPrefix = 'course_lectures_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
