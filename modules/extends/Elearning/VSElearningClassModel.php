<?php
/**
 * Class VSElearningClassModel
 * @category Module
 * @package Elearning
 * @author Spider (Thanh Tung) <tung.lct@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSElearningClassModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'classes';
    protected $_primaryKey     = 'classes_id';
    protected $_fieldPrefix    = 'classes_';

    protected $_tableTeachClass    = TABLE_PREFIX . 'teachers_classes';
    protected $_prefixTeacherClass = 'teachers_classes_';

    protected $_tableClassLesson  = TABLE_PREFIX . 'classes_lessons';
    protected $_prefixClassLesson = 'classes_lessons_';

    protected $_tableUserClass  = TABLE_PREFIX . 'users_classes';
    protected $_prefixUserClass = 'users_classes_';

    public $modelElearning = null;
    public $modelLesson = null;
    public $modelTeacher = null;
    public $modelStudent = null;
    public $modelExercise = null;

    public function getByProducts($products = [], $filters = []) {
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'product_id IN ('.VSString::implode(',', VSArray::parseInt( VSArray::keys($products))).')';

        // Currently just prepare for dynamic sorting later with filters
        $order = ' ORDER BY '.$this->_fieldPrefix.'register_time, '.$this->_fieldPrefix.'start_time, '.$this->_fieldPrefix.'end_time';
        $sql .= $order;

        $data = $this->query($sql);

        if(empty($data)) return [];

        return $this->parseEntities($data);
    }

    public function updateStudentLimit($id = 0, VSDateTime $time = null)
    {
        $id = intval($id);
        if (empty($id)) {
            return false;
        }

        $result = $this->update(
            [ $this->_prefixUserClass.'limit_time' => $time->format(VSDateTime::DB_DATETIME) ],
            [ $this->_prefixUserClass.'id' => $id ], '', $this->_tableUserClass
        );

        if (false === $result) {
            return false;
        }

        return true;
    }

    public function search($title = '', $columns = [], $extra = [])
    {
        $result = [];
        // Converting datetime input value
        if (isset($extra['from'])) {
            $from = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['from'] . ' 00:00:00');
        }

        if (isset($extra['to'])) {
            $to = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['to'] . ' 24:00:00');
        }

        // If title is not empty, using fulltext search for title
        if (!empty($title)) {

            if (isset($extra['from'])) {
                $conditions['start_time >='] = $from;
            }

            if (isset($extra['to'])) {
                $conditions['start_time <='] = $to;
            }

            $result = parent::search($title, $columns, $conditions);
        } else {
            if (empty($extra['author']) && empty($extra['from']) && empty($extra['to'])) {
                throw new VSException(
                    'Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết',
                    'article_filter_empty'
                );
            }

            $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE 1=1 ';

            if (!empty($extra['from'])) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'start_time>=' . $this->doQuote($from) . ' ';
            }

            if (!empty($extra['to'])) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'start_time<=' . $this->doQuote($to) . ' ';
            }

            $result = $this->getPagingByCustomSQL($sql);
        }

        $items = [];
        if (!empty($result)) {
            if (empty($title)) {
                foreach ($result as $data) {
                    $item                         = clone $this->_entity->init($data);
                    $this->_items[$item->getId()] = $items[$item->getId()] = $item;
                }
            } else {
                $items = $result;
            }
        }

        return $items;
    }

    public function edit($classId = 0, $data = [])
    {
        $class = parent::getItem($classId);
        // Edit linked product
        $modelProduct = VSModel::load('Product');
        if(empty($class->getProductId())) {
            $data['product_id'] = $modelProduct->add([
                'title' => $data['title'],
                'sku' => $data['sku'],
                'intro' => 'Sản phẩm cho khóa học',
                'type' => VSProductType::VIRTUAL,
                'price' => $data['price'],
                'status' => 1,
                'visibility' => VSProductVisibility::NOT_INDIVIDUALLY
            ]);
        } else {
            $modelProduct->edit($class->getProductId(), [
                'title' => $data['title'],
                'sku' => $data['sku'],
                'price' => $data['price'],
                'status' => $class->getStatus()
            ]);
        }

        // First edit class data
        $class = parent::edit($classId, $data);

        // Add teachers to class
        $this->addTeachers($classId, $data['teacher_ids']);
        // // Add lessons to class
        $this->addLessons($classId, $data['lessons']);
        // Add excercise
        $this->addExercises($classId, $data['exercises']);
        // Add user to class
        $this->addStudents($classId, $data['users']);

        return $class;
    }

    public function add($data = [])
    {
        // Creating linked product
        $modelProduct = VSModel::load('Product');
        $data['product_id'] = $modelProduct->add([
            'title' => $data['title'],
            'sku' => $data['sku'],
            'intro' => 'Sản phẩm cho khóa học',
            'type' => VSProductType::VIRTUAL,
            'price' => $data['price'],
            'status' => 1,
            'visibility' => VSProductVisibility::NOT_INDIVIDUALLY
        ]);

        // Begining the transaction
        $classId = parent::add($data);
        // Add teachers to class
        $this->addTeachers($classId, $data['teacher_ids']);
        // // Add lessons to class
        $this->addLessons($classId, $data['lessons']);
        // Add excercise
        $this->addExercises($classId, $data['exercises']);
        // Add user to class
        $this->addStudents($classId, $data['users']);

        return $classId;
    }

    public function addExercises($classId = 0, $data = []) {
        if(empty($classId)) {
            throw new VSException(__METHOD__.' - Class id is empty');
        }

        if(empty($data)) return;

        $class = parent::getItem($classId);
        $this->modelExercise->addToObject($class, $data);
    }

    public function getAll($active = false)
    {
        $elements = [];
        //  $where    = [$this->_fieldPrefix . '' => ];
        //  if ($active) {
        //      $where = VSArray::merge($where, [$this->_fieldPrefix . 'status' => 1]);
        //  }
        $elements['order'] = $this->_primaryKey . ' desc';
        if (VSRequest::get('sort')) {
            $elements['order'] = $this->_fieldPrefix . VSRequest::get('sort') . ' ' . VSRequest::get('order');
        }

        //  $elements['pagesize'] = ;
        $data = $this->getPagingData($elements);

        $classes = $this->parseEntities($data);

        return $classes;
    }
    /**
     * GetItem
     * @param  integer $itemId
     * @param boolean $reload reload item (query db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $class = parent::getItem($itemId, $reload);

        $class->addTeachers($this->modelTeacher->getByClassId($class->getId()))
            ->addLessons($this->modelLesson->getByClassId($class->getId()))
            ->addExercises($this->modelExercise->getByObject($class))
            ->addStudents($this->modelStudent->getByClassId($class->getId()))
            ;

        if(!empty($class->getProductId())) {
            $class->setProduct(
                VSModel::load('Product')->getItem($class->getProductId())
            );
        }

        return $class;
    }

    public function deleteLesson($classId = 0, $lessonId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $classId  = intval($classId);
        $lessonId = intval($lessonId);

        $sql = 'DELETE FROM ' . $this->_tableClassLesson . ' ' .
        'WHERE ' . $this->_prefixClassLesson . 'class_id=? ' .
        'AND ' . $this->_prefixClassLesson . 'lesson_id=? ';

        $result = $this->query($sql, [$classId, $lessonId]);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }

        return true;
    }
    public function __deleteTeacher($classId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $classId = intval($classId);

        $sql = 'DELETE FROM ' . $this->_tableTeachClass .
        ' WHERE ' . $this->_prefixTeacherClass . 'class_id=? ' .

        $result = $this->query($sql, [$classId]);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }

        return true;
    }

    public function addTeachers($classId, $teacherIds = [])
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Class id is empty');
        }

        $class = parent::getItem($classId);

        return $this->modelTeacher->assignClass($class, $teacherIds);
    }

    public function addLessons($classId = 0, $data = [])
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Class id is empty');
        }

        $class = parent::getItem($classId);
        return $this->modelLesson->addToClass($class, $data);
    }

    public function addStudents($classId = 0, $data = [])
    {
        if(empty($classId)) {
            throw new VSException(__METHOD__.' - Class id is empty');
        }

        $class = parent::getItem($classId);
        return $this->modelStudent->addToClass($class, $data);
    }

    public function __deleteUser($classId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $classId = intval($classId);

        $sql = 'DELETE FROM ' . $this->_tableUserClass .
        ' WHERE ' . $this->_prefixUserClass . 'class_id=? ';

        $result = $this->query($sql, [$classId]);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }
        return true;
    }

    public function removeStudent($classStudentId = 0)
    {
        if (empty($classStudentId)) return;

        $sql = 'DELETE FROM ' . $this->_tableUserClass . '
            WHERE ' . $this->_prefixUserClass . 'id = ?';

        $result = $this->massDelete([
            $this->_prefixUserClass.'id' => intval($classStudentId)
        ], $this->_tableUserClass);

        return $result;
    }

    public function getLimitUsers($classId, $userIds = [])
    {
        if (empty($classId) || empty($userIds)) {
            throw new VSException(__METHOD__ . 'Class id or User id is empty');
        }
        $sqlString = 'SELECT ' . $this->_prefixUserClass . 'user_id, ' . $this->_prefixUserClass . 'limit_time FROM ' . $this->_tableUserClass . ' AS a ' .
        'WHERE ' . $this->_prefixUserClass . 'class_id=?  AND ' . $this->_prefixUserClass . 'user_id in(' . VSString::implode(', ', $userIds) . ')';

        $data   = $this->query($sqlString, [$classId]);
        $limits = [];
        foreach ($data as $key => $value) {
            $limits[$value['users_classes_user_id']] = $value['users_classes_limit_time'];
        }
        return $limits;
    }

    public function getEnrollUsers($classId = 0, $userIds = [])
    {
        if (empty($classId) || empty($userIds)) {
            return [];
        }

        $sqlString = 'SELECT ' . $this->_prefixUserClass . 'user_id, ' . $this->_prefixUserClass . 'enroll_code FROM ' . $this->_tableUserClass . ' AS a ' .
        'WHERE ' . $this->_prefixUserClass . 'class_id=?  AND ' . $this->_prefixUserClass . 'user_id in(' . VSString::implode(', ', $userIds) . ')';

        $data        = $this->query($sqlString, [$classId]);
        $enroll_code = [];
        foreach ($data as $key => $value) {
            $enroll_code[$value['users_classes_user_id']] = $value['users_classes_enroll_code'];
        }
        return $enroll_code;
    }

    public function getClassOfUser(VSUserEntity $user)
    {
        $sqlString = 'SELECT cl.* FROM ' . $this->_tableName . ' AS cl LEFT JOIN ' . $this->_tableUserClass . ' AS uc ON cl.' . $this->_fieldPrefix . 'id = uc.' . $this->_prefixUserClass . 'class_id WHERE uc.' . $this->_prefixUserClass . 'user_id =' . $user->getId();
        $data      = $this->query($sqlString);

        $class = [];
        foreach ($data as $row) {
            $item                  = $this->parseEntity($row);
            $class[$item->getId()] = $item;
        }
        return $class;
    }

//get status user Enrolled
    public function isEnrolled(VSUserEntity $user, VSElearningClassEntity $class)
    {
        $sqlString = 'SELECT ' . $this->_prefixUserClass . 'is_enrolled FROM ' . $this->_tableUserClass . ' WHERE ' . $this->_prefixUserClass . 'user_id = ' . $user->getId() . ' AND ' . $this->_prefixUserClass . 'class_id = ' . $class->getId() . ' LIMIT 1';
        $data      = $this->query($sqlString);
        $enrolled  = current($data)['users_classes_is_enrolled'];
        if (!$enrolled) {
            return false;
        }

        return true;
    }

//check Enrolled input

    public function checkInputEnrolled(VSUserEntity $user, VSElearningClassEntity $class, $code)
    {
        $sqlString = 'SELECT * FROM ' . $this->_tableUserClass . '
            WHERE ' . $this->_prefixUserClass . 'user_id = ' . $user->getId() . '
            AND ' . $this->_prefixUserClass . 'class_id = ' . $class->getId() . '
            AND ' . $this->_prefixUserClass . 'enroll_code = ' . $this->doQuote($code) . '  LIMIT 1';

        $data = $this->query($sqlString);
        if (count($data)) {
            //updata status Enroll
            $sql = 'UPDATE ' . $this->_tableUserClass . ' SET ' . $this->_prefixUserClass . 'is_enrolled =1 WHERE ' . $this->_prefixUserClass . 'user_id=? AND ' . $this->_prefixUserClass . 'class_id =? AND ' . $this->_prefixUserClass . 'enroll_code =' . '?';

            $data = $this->query($sql, [$user->getId(), $class->getId(), $code]);
            return true;
        }
        return false;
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

        $this->modelElearning = VSModel::load('Elearning');
        $this->modelLesson = VSModel::load($this->modelElearning, 'ClassLesson');
        $this->modelTeacher = VSModel::load($this->modelElearning, 'Teacher');
        $this->modelStudent = VSModel::load($this->modelElearning, 'Student');
        $this->modelExercise = VSModel::load($this->modelElearning, 'Exercise');
    }
}
