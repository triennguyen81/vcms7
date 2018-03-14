<?php
/**
 * Class VSCourseModel
 * @category Module
 * @package Course Announcement
 * @author Tai Pham <tai.pt@vietsol.net>
 * @copyright 2018
 * @version 1.0.0
 * @since VCMS 7.0, Course Announcement 1.0
 */

class VSCourseAnnouncementModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'course_announcements';
    protected $_primaryKey  = 'course_announcements_id';
    protected $_fieldPrefix = 'course_announcements_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __fieldCourseId()
    {
        return $this->_fieldPrefix . 'course_id';
    }

    /**
     * get all courses in table
     * @param  boolean $getDisabled just get any courses with status=1 if false, otherwise get all
     * @return array array object course entity
     */
    public function getAll($courseId, $getDisabled = true)
    {
        $courseId = intval($courseId);
        if (empty($courseId)) {
            return [];
        }

        $where = [$this->__fieldCourseId() => $courseId];

        if (!$getDisabled) {
            $where[$this->_fieldPrefix . 'status'] = 1;
        }

        $list = $this->get([], $where);

        return $this->parseEntities($list);
    }
}
