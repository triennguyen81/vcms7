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

    protected $_tableTeachClass = TABLE_PREFIX . 'teachers_classes';
    protected $_prefixTeacherClass    = 'teachers_classes_';

    protected $_tableClassLesson = TABLE_PREFIX . 'classes_lessons';
    protected $_prefixClassLesson   = 'classes_lessons_';

    protected $_tableUserClass = TABLE_PREFIX . 'users_classes';
    protected $_prefixUserClass    = 'users_classes_';

    public function updateUserLimit($classId, $userId, $date)
    {
        if (!$classId || !$userId || !$date) {
            return false;
        }

        $dt = $date;
        if (!$dt) {
            $dt = date('Y-m-d', 0) . ' 00:00:00';
        } else {
            $dt = $this->__formatDate($dt);
        }

        $sql = 'UPDATE ' . $this->_tableUserClass .'
            SET ' . $this->_prefixUserClass . 'limit_time = ' . $this->doQuote($dt) .'
            WHERE ' . $this->_prefixUserClass . 'class_id = ?
            AND ' . $this->_prefixUserClass . 'user_id = ?';

        $result = $this->query($sql, array($classId, $userId));
        if ($result === false) {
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

    public function edit($id = 0, $data = [])
    {
        // First edit class data
        parent::edit($id, $data);

        $this->__addUsers($id, $data);
        // $this->__addTeachers($id, $data['teacher_ids']);
        $this->__addLessons($id, $data);

        if ($data['exercise_ids'] && $data['end_times_exercise']) {
            $data_exercise = array_combine($data['exercise_ids'], $data['end_times_exercise']);
            $modelExercise = VSModel::load($this, 'Exercise');
            $modelExercise->removeFromItem('class', $id);
            $modelExercise->addToItems('class', $id, $data_exercise);
        }

        return true;
    }

    public function add($data = [])
    {
        // Begining the transaction
        $classId = parent::add($data);

        // Add user to class
        $this->__addUsers($classId, $data);
        // Add lessons to class
        $this->__addLessons($classId, $data);
        // Add teachers to class
        // $this->__addTeachers($classId, $data['teacher_ids']);

        if ($data['exercise_ids'] && $data['end_times_exercise']) {

            $data_exercise = array_combine($data['exercise_ids'], $data['end_times_exercise']);
            $modelExercise = VSModel::load($this, 'Exercise');
            $modelExercise->addToItems('class', $classId, $data_exercise);
        }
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
    }

    public function getAll($active = false)
    {
        $elements = [];
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        $elements['order'] = $this->_primaryKey . ' desc';
        if (VSRequest::get('sort')) {
            $elements['order'] = $this->_fieldPrefix . VSRequest::get('sort') . ' ' . VSRequest::get('order');
        }

        //  $elements['pagesize'] = ;
        $data = $this->getPagingData($elements);

        $classes = $this->parseEntities($data);
        //Load Teacher for class(need help upgrade this code to optimize)
        $modelUser = VSModel::load('User');
        foreach ($classes as $key => $value) {
            $idTeachers = $this->getTeacherById($value->getId());
            $teachers   = $modelUser->getByIds($idTeachers);
            $value->addTeachers($teachers);
        }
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

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_user', 0)
            && VSModule::checkInstall('User')) {
            $modelUser  = VSModel::load('User');
            $idTeachers = $this->getTeacherById($class->getId());
            $teachers   = $modelUser->getByIds($idTeachers);
            $class->addTeachers($teachers);

            $userIds  = $this->getUserById($class->getId());
            $students = $modelUser->getByIds($userIds);
            $class->addStudents($students);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_lessons', 0)) {
            $modelLesson = VSModel::load('Elearning');
            $lessons     = $modelLesson->getByClassId($class->getId());
            $class->addLessons($lessons);
        }

        $modelExercise = VSModel::load($this, 'Exercise');
        $exercise      = $modelExercise->getExerciseObjects('class', array($class->getId()));
        $class->addExercises($exercise);

        return $class;
    }
    /**
     * get Teacher by class ID
     * @param idClass
     * @return array Id teacher
     */
    public function getTeacherById($classId)
    {
        if (empty($classId)) {
            throw new VSExeption(__METHOD__ . ' - Id class is empty');
        }

        $classId = intval($classId);

        $sql = 'SELECT a.' . $this->_prefixTeacherClass . 'teacher_id FROM ' . $this->_tableTeachClass . ' a ' .
        'WHERE ' . $this->_prefixTeacherClass . 'class_id=? ' .
        'ORDER BY a.' . $this->_prefixTeacherClass . 'created_at DESC';

        $data = $this->query($sql, array($classId));

        $teachIds = [];
        foreach ($data as $key => $value) {
            $teachIds[] = $value['teachers_classes_teacher_id'];
        }
        return $teachIds;
    }

    public function deleteLesson($classId = 0, $lessonId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $classId  = intval($classId);
        $lessonId = intval($lessonId);

        $sql = 'DELETE FROM ' . $this->_tableClassLesson . ' ' .
        'WHERE ' . $this->_prefixClassLesson. 'class_id=? ' .
        'AND ' . $this->_prefixClassLesson. 'lesson_id=? ';

        $result = $this->query($sql, array($classId, $lessonId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }

        return true;
    }
    private function __deleteTeacher($classId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $classId = intval($classId);

        $sql = 'DELETE FROM ' . $this->_tableTeachClass .
        ' WHERE ' . $this->_prefixTeacherClass . 'class_id=? ' .

        $result = $this->query($sql, array($classId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }

        return true;
    }
    private function __addTeachers($classId, $teacher_ids = [])
    {

        if (empty($classId)) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Class id is empty');
        }

        // Start building mass insert query
        $data = array(
            $this->_prefixTeacherClass . 'class_id' => $classId,
        );

        $arrValues = $arrBind = [];
        foreach ($teacher_ids as $id) {
            $data[$this->_prefixTeacherClass . 'teacher_id'] = $id;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableTeachClass . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add teachers to class error');
        }

        return true;
    }

    private function __addLessons($classId = 0, $data = [])
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Class id is empty');
        }

        // If no lesson added, just return
        if(empty($data['lesson_ids'])) return;

        // Start building mass insert query
        $dataLesson = [ $this->_prefixClassLesson. 'class_id' => $classId ];

        $arrValues = $arrBind = [];
        foreach ($data['lesson_ids'] as $key => $lessonId) {
            $dataLesson[$this->_prefixClassLesson. 'lesson_id'] = $lessonId;

            $inputStartTime = $data['start_times'][$lessonId];
            if (empty($inputStartTime)) {
                $startTime = VSDateTime::create()->format(VSDateTime::DB_DATETIME);
            } else {
                $startTime = VSDateTime::createFromFormat('d/m/Y', $inputStartTime)->format(VSDateTime::DB_DATETIME);;
            }

            $dataLesson[$this->_prefixClassLesson. 'start_time'] = $startTime;

            $inputEndTime = $data['end_times'][$lessonId];
            if (empty($inputEndTime)) {
                $endTime = VSDateTime::create()->format(VSDateTime::DB_DATETIME);
            } else {
                $endTime = VSDateTime::createFromFormat('d/m/Y', $date)->format(VSDateTime::DB_DATETIME);
            }

            $dataLesson[$this->_prefixClassLesson. 'end_time'] = $endTime;

            $arrValues = VSArray::merge(VSArray::values($dataLesson), $arrValues);
            $arrBind[] = '(?,?,?,?)';
        }

        $insertSql = 'INSERT INTO ' . $this->_tableClassLesson . '
            (' . VSDatabase::getColumnString('', VSArray::keys($dataLesson)) . ')
            VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add lessions to class error');
        }

        return true;
    }

    private function __createEnrollCode($length, $skuClass = '')
    {
        $characters       = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);

        $enrollCode = '';
        if ($number <= 0 || !is_numeric($number)) {
            $number = 10;
        }

        for ($i = 0; $i < $length; $i++) {
            $enrollCode .= $characters[rand(0, $charactersLength - 1)];
        }

        if (empty($skuClass)) {
            return $enrollCode;
        }

        return $skuClass . '-' . $enrollCode;
    }

    private function __addUsers($classId = 0, $data = [])
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Class id is empty');
        }

        if(empty($data['user_ids'])) return;

        // Start building mass insert query
        $dataUser = array(
            $this->_prefixUserClass . 'class_id' => $classId
        );

        $arrValues = $arrBind = [];
        foreach ($data['user_ids'] as $key => $userId) {
            $dataUser[$this->_prefixUserClass . 'user_id']     = $userId;
            $dataUser[$this->_prefixUserClass . 'status']      = 1;
            $dataUser[$this->_prefixUserClass . 'is_enrolled'] = 0;
            $dataUser[$this->_prefixUserClass . 'enroll_code'] = $this->__createEnrollCode(6, $data['sku']);

            $limitTime = $data['limit_time'][$userId];
            if (empty($limitTime)) {
                $limitTime = VSDateTime::create()->format(VSDateTime::DB_DATETIME);
            } else {
                $limitTime = VSDateTime::createFromFormat('d/m/Y', $limitTime)->format(VSDateTime::DB_DATETIME);;
            }

            $dataUser[$this->_prefixUserClass . 'limit_time'] = $limitTime;

            $arrValues = VSArray::merge(VSArray::values($dataUser), $arrValues);
            $arrBind[] = '(?,?,?,?,?,?)';
        }

        $insertSql = 'INSERT INTO ' . $this->_tableUserClass . '
            (' . VSDatabase::getColumnString('', array_keys($dataUser)) . ')
            VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add user to class error');
        }

        return true;
    }

    private function __deleteUser($classId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $classId = intval($classId);

        $sql = 'DELETE FROM ' . $this->_tableUserClass .
        ' WHERE ' . $this->_prefixUserClass . 'class_id=? ';

        $result = $this->query($sql, array($classId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }
        return true;
    }

    public function deleteUser($classId = 0, $userId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $classId = intval($classId);
        $userId  = intval($userId);

        $sql = 'DELETE FROM ' . $this->_tableUserClass . ' ' .
        'WHERE ' . $this->_prefixUserClass . 'class_id=? ' .
        'AND ' . $this->_prefixUserClass . 'user_id=? ';

        $result = $this->query($sql, array($classId, $userId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting usre class error. Query: ' . $sql);
        }

        return true;
    }

    public function getUserById($classId)
    {
        if (empty($classId)) {
            throw new VSExeption(__METHOD__ . ' - Id class is empty');
        }

        $classId = intval($classId);

        $sql = 'SELECT a.' . $this->_prefixUserClass . 'user_id FROM ' . $this->_tableUserClass . ' a ' .
        'WHERE ' . $this->_prefixUserClass . 'class_id=? ' .
        'ORDER BY a.' . $this->_prefixUserClass . 'created_at DESC';

        $data = $this->query($sql, array($classId));

        $userIds = [];
        foreach ($data as $key => $value) {
            $userIds[] = $value['users_classes_user_id'];
        }
        return $userIds;
    }

    public function getLimitUsers($classId, $userIds = [])
    {
        if (empty($classId) || empty($userIds)) {
            throw new VSException(__METHOD__ . 'Class id or User id is empty');
        }
        $sqlString = 'SELECT a.' . $this->_prefixUserClass . 'user_id, a.' . $this->_prefixUserClass . 'limit_time FROM ' . $this->_tableUserClass . ' AS a ' .
        'WHERE ' . $this->_prefixUserClass . 'class_id=?  AND ' . $this->_prefixUserClass . 'user_id in(' . VSString::implode(', ', $userIds) . ')';

        $data   = $this->query($sqlString, array($classId));
        $limits = [];
        foreach ($data as $key => $value) {
            $limits[$value['users_classes_user_id']] = $value['users_classes_limit_time'];
        }
        return $limits;
    }

    public function getEnrollUsers($classId, $userIds = [])
    {
        if (empty($classId) || empty($userIds)) {
            throw new VSException(__METHOD__ . 'Class id or User id is empty');
        }
        $sqlString = 'SELECT a.' . $this->_prefixUserClass . 'user_id, a.' . $this->_prefixUserClass . 'enroll_code FROM ' . $this->_tableUserClass . ' AS a ' .
        'WHERE ' . $this->_prefixUserClass . 'class_id=?  AND ' . $this->_prefixUserClass . 'user_id in(' . VSString::implode(', ', $userIds) . ')';

        $data        = $this->query($sqlString, array($classId));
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
            AND ' . $this->_prefixUserClass . 'enroll_code = '.$this->doQuote($code).'  LIMIT 1';

        $data      = $this->query($sqlString);
        if (count($data)) {
            //updata status Enroll
            $sql = 'UPDATE ' . $this->_tableUserClass . ' SET ' . $this->_prefixUserClass . 'is_enrolled =1 WHERE ' . $this->_prefixUserClass . 'user_id=? AND ' . $this->_prefixUserClass . 'class_id =? AND ' . $this->_prefixUserClass . 'enroll_code =' . '?';

            $data = $this->query($sql, array($user->getId(), $class->getId(), $code));
            return true;
        }
        return false;
    }

}
