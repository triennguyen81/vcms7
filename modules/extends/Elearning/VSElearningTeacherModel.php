<?php
/**
 * Class VSElearningTeacherModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

require_once VS_EXTEND_PATH . 'User' . DS . 'VSUserModel' . PHP_EXT;

class VSElearningTeacherModel extends VSUserModel
{
    private static $__instance     = null;
    protected $_tableTeacherClass  = TABLE_PREFIX . 'teachers_classes';
    protected $_prefixTeacherClass = 'teachers_classes_';

    public $modelUser = null;

    public function unassignClass(VSElearningClassEntity $class, $teacherId = 0) {
        return $this->massDelete([
            $this->_prefixTeacherClass.'class_id' => $class->getId(),
            $this->_prefixTeacherClass.'teacher_id' => $teacherId
        ], $this->_tableTeacherClass);
    }

    public function assignClass(VSElearningClassEntity $class, $teacherIds = []) {
        if(empty($teacherIds)) return;

        // Start building mass insert query
        $data = [
            $this->_prefixTeacherClass . 'class_id' => $class->getId()
        ];

        $arrValues = $arrBind = [];
        foreach ($teacherIds as $id) {
            $data[$this->_prefixTeacherClass . 'teacher_id'] = $id;

            $arrValues = VSArray::merge(VSArray::values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO ' . $this->_tableTeacherClass . '
            (' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')
            VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add teachers to class error');
        }

        return true;
    }

    public function getByClassId($classId = 0)
    {
        if (empty($classId)) {
            throw new VSExeption(__METHOD__ . ' - Class id is empty');
        }

        if (!VSSetting::s(VSRequest::vs(0) . '_has_teacher', 1) || !VSModule::checkInstall('User')) {
            return [];
        }

        $classId = intval($classId);

        $sql = 'SELECT tc.*, u.* FROM ' . $this->_tableTeacherClass . ' tc
            LEFT JOIN ' . $this->_tableName . ' u
                ON u.' . $this->_primaryKey . ' = tc.' . $this->_prefixTeacherClass . 'teacher_id
            WHERE tc.' . $this->_prefixTeacherClass . 'class_id = ' . $classId . '
            ORDER BY tc.' . $this->_prefixTeacherClass . 'created_at DESC';

        $data = $this->query($sql);
        if (empty($data)) {
            return [];
        }

        foreach ($data as $row) {
            $user    = $this->modelUser->parseEntity($row);
            $teacher = $this->parseEntity($row);
            $teacher->addUser($user);

            $teachers[$teacher->getId()] = $teacher;
        }

        return $teachers;
    }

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

        $this->modelUser = VSModel::load('User');
    }

    public function getAll($active = false)
    {
        return $this->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));
    }
}
