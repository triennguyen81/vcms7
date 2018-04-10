<?php
/**
 * Class VSCoursePublicModel
 * @category Module
 * @package Course
 * @author (Thịnh Ngô) <thinh.nlh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCoursePublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'courses';
    protected $_primaryKey  = 'courses_id';
    protected $_fieldPrefix = 'courses_';
    protected $_useCategory = true;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

    }

    /**
     * get all courses in table
     * @param  boolean $getDisabled just get any courses with status=1 if false, otherwise get all
     * @return array array object course entity
     */
    public function getRecent($limit)
    {
        $data = $this->get([], ' ', 'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT ' . $limit);

        $courses = $this->parseEntities($data);

        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $categories          = $modelCategory->getByModule('Course');

        $modelCategoryObject->mapItems($courses, $categories);

        return $courses;
    }

    public function getAll($filters = [])
    {
        $elements = [
            'paging' => true,
            'order'  => $this->_primaryKey . ' DESC',
        ];

        $list    = $this->getPaging($elements);
        $courses = $this->parseEntities($list);

        return $courses;
    }

    public function getByCategories($ids = [], $filters = [])
    {

    }
}
