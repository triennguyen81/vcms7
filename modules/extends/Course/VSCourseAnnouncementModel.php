<?php
/**
 * Class VSCourseModel
 * @category Module
 * @package Course Announcement
 * @author Tai.pham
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

    /**
     * get all announcement of course in table
     * @param  boolean $getDisabled just get any courses with status=1 if false, otherwise get all
     * @return array array object course entity
     */

    private function __fieldCourseId()
    {
        return $this->_fieldPrefix . 'course_id';
    }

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

        $announcements = $this->parseEntities($list);

        $adminModel = VSModel::load('Admin');

        $authorIds = array();

        foreach ($announcements as $announcement) {
            $authorIds[] = $announcement->getAuthorId();
        }

        $authors = $adminModel->getByIds($authorIds);

        foreach ($announcements as $announcement) {
            if (isset($authors[$announcement->getAuthorId()]) && $authors[$announcement->getAuthorId()] instanceof VSAdminEntity) {
                $announcement->addAuthor($authors[$announcement->getAuthorId()]);
            }
        }

        return $announcements;
    }
}
