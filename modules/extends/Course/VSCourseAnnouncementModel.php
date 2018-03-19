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

    private function loadForAuthor($data)
    {
        $modelAdmin = VSModel::load('Admin');

        $authorIds = array();

        foreach ($data as $item) {
            $authorIds[] = $item->getAuthorId();
        }

        $authors = $modelAdmin->getByIds($authorIds);

        foreach ($data as $item) {
            if (isset($authors[$item->getAuthorId()]) && $authors[$item->getAuthorId()] instanceof VSAdminEntity) {
                $item->addAuthor($authors[$item->getAuthorId()]);
            }
        }

        return $data;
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

        return $this->loadForAuthor($announcements);
    }

    public function search($keyword, $courseId)
    {
        $list = parent::search($keyword);

        $announcements = array();

        foreach ($list as $key => $announcement) {
            if ($announcement->getCourseId() == $courseId) {
                $announcements[$announcement->getId()] = $announcement;
            }            
        }

        return $this->loadForAuthor($announcements);
    }
}
