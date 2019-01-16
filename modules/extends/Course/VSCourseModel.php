<?php
/**
 * Class VSCourseModel
 */

require_once __DIR__ . DS . 'VSCourseStatus' . PHP_EXT;
require_once __DIR__ . DS . 'VSCourseType' . PHP_EXT;
class VSCourseModel extends VSModelBackend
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
    public function getAll($getDisabled = true)
    {

        $elements = [
            'paging' => true,
            'order'  => $this->_primaryKey . ' DESC',
        ];
        // ddd($elements);
        $list    = $this->getPagingData($elements);
        $courses = $this->parseEntities($list);

        $adminModel = VSModel::load('Admin');
        $teacherIds = array();

        foreach ($courses as $course) {
            $teacherIds[] = $course->getTeacherId();
        }

        $teachers = $adminModel->getByIds($teacherIds);

        foreach ($courses as $course) {
            if (isset($teachers[$course->getTeacherId()]) && $teachers[$course->getTeacherId()] instanceof VSAdminEntity) {
                $course->addTeacher($teachers[$course->getTeacherId()]);
            }
        }

        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $categories          = $modelCategory->getByModule('Course');

        $modelCategoryObject->mapItems($courses, $categories);

        return $courses;
    }
}
