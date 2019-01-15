<?php
/**
 * Class VSCourseSectionPublicModel
 * @category Module
 * @package CourseSection
 * @author Tài Nguyễn <tai.nn@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.4.1
 * @since VCMS 7.0, Banner 1.0
 */

class VSCourseSectionPublicModel extends VSModelPublic
{

    protected $_tableName   = TABLE_PREFIX . 'course_sections';
    protected $_fieldPrefix = 'course_sections_';
    protected $_primaryKey  = 'course_sections_id';

    // private $__modelImage   = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        // $this->__modelImage = VSModel::load($this, "Image");
    }
    private function __fieldCourseId()
    {
        return $this->_fieldPrefix . 'course_id';
    }
    // public function getAll($getDisabled = true)
    // {

    //     $elements['order']  = $this->_primaryKey . ' DESC';
    //     $list               = $this->getPagingData($elements,false);

    //     return $this->parseEntities($list);
    // }
    public function getAll($courseId, $getDisabled = true)
    {

        $data     = $this->get([], [$this->__fieldCourseId() => $courseId], ' ORDER BY ' . $this->_primaryKey . ' ASC');
        $sections = $this->parseEntities($data);

        $lecturesModel = VSModel::load($this, 'Lecture');

        foreach ($sections as $section) {
            $section->addLectures($lecturesModel->getAll($section->getId()));
        }

        return $sections;
    }
    // public function getPrimaryId()
    // {
    //     $sql =  'SELECT' .$this->_primaryKey. 'FROM '. $this->_tableName;
    //     $result=$this->query($sql);
    //     return $this->parseEntities($result);
    // }
}
