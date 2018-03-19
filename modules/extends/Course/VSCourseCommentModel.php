<?php
/**
 * Class VSCourseCommentModel
 * @category Module
 * @package Course Announcement Comment
 * @author Tai Pham <tai.pt@vietsol.net>
 * @copyright 2018
 * @version 1.0.0
 * @since VCMS 7.0, Course Announcement Comment 1.0
 */

class VSCourseCommentModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'course_announcement_comments';
    protected $_primaryKey  = 'course_announcement_comments_id';
    protected $_fieldPrefix = 'course_announcement_comments_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __fieldAnnouncementId()
    {
        return $this->_fieldPrefix . 'announcement_id';
    }

    /**
     * get all courses in table
     * @param  boolean $getDisabled just get any courses with status=1 if false, otherwise get all
     * @return array array object course entity
     */
    private function loadForAuthor($data)
    {
        $modelUser = VSModel::load('User');

        $authorIds = array();

        foreach ($data as $item) {
            $authorIds[] = $item->getAuthorId();
        }

        $authors = $modelUser->getByIds($authorIds);

        foreach ($data as $item) {
            if (isset($authors[$item->getAuthorId()]) && $authors[$item->getAuthorId()] instanceof VSUserEntity) {
                $item->addAuthor($authors[$item->getAuthorId()]);
            }
        }

        return $data;
    }

    public function getAll($announcementId, $getDisabled = true)
    {
        $announcementId = intval($announcementId);

        if (empty($announcementId)) {
            return [];
        }

        $where = [$this->__fieldAnnouncementId() => $announcementId];

        if (!$getDisabled) {
            $where[$this->_fieldPrefix . 'status'] = 1;
        }

        $list = $this->get([], $where);

        $comments = $this->parseEntities($list);
        
        return $this->loadForAuthor($comments);
    }

    public function search($keyword, $announcementId)
    {
        $list = parent::search($keyword, ['content']);

        $comments = array();

        foreach ($list as $key => $comment) {
            if ($comment->getAnnouncementId() == $announcementId) {
                $comments[$comment->getId()] = $comment;
            }            
        }
        
        return $this->loadForAuthor($comments);
    }
}
