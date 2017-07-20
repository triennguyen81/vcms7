<?php
/**
 * Class VSElearningClassModel
 * @category Module
 * @package Elearning
 * @author Spider (Thanh Tung) <tung.lct@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSElearningClassModel extends VSModelBackend {
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'classes';
    protected $_primaryKey     = 'classes_id';
    protected $_fieldPrefix    = 'classes_';

    protected $_tcTableName      = TABLE_PREFIX . 'teachers_classes';     
    protected $_tcPrefix    = 'teachers_classes_';

    protected $_clTableName      = TABLE_PREFIX . 'classes_lessons';     
    protected $_clPrefix    = 'classes_lessons_';

    protected $_ucTableName = TABLE_PREFIX . 'users_classes';
    protected $_ucPrefix = 'users_classes_';

    public function updateLimit($classId,$userId,$date){
        if(!$classId || !$userId || !$date)
            return false;

        $dt=$date;
        if(!$dt) $dt=date('Y-m-d',0)." 00:00:00";
        else $dt=$this->__formatDate($dt);

        $sql = "UPDATE " . $this->_ucTableName.
        " SET " . $this->_ucPrefix . "limit_time='".$dt."'".
        " WHERE " . $this->_ucPrefix . "class_id=?".
        ' AND '.$this->_ucPrefix.'user_id=?';
        
        $result = $this->query($sql, array($classId,$userId));
        if ($result === false) {
            return false;
        }

        return true;
    }

    public function search($title = "", $columns = array(), $extra = array())
    {
        $result = array();
        // Converting datetime input value
        if (isset($extra['from'])) {
            $from = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['from'] . ' 00:00:00');
        }

        if (isset($extra['to'])) {
            $to = VSDatetime::getDateTimeString(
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
                    "Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết",
                    'article_filter_empty'
                );
            }

            $sql = "SELECT * FROM " . $this->_tableName . " WHERE 1=1 ";
            
            if (!empty($extra['from'])) {
                $sql .= "AND " . $this->_fieldPrefix . 'start_time>=' . $this->doQuote($from) . " ";
            }

            if (!empty($extra['to'])) {
                $sql .= "AND " . $this->_fieldPrefix . 'start_time<=' . $this->doQuote($to) . " ";
            }

            $result = $this->getPagingByCustomSQL($sql);
        }

        $items = array();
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

    public function edit($id = 0, $data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        parent::edit($id, $data);

        if($data['teacher_ids']){
            $this->__deleteTeacher($id);
            $this->__addTeachers($id,$data['teacher_ids']);
        }        

        if($data['lesson_ids']) $this->__addLessons($id, $data);

        if($data['user_ids']){
            // $this->__deleteUser($id);
            $this->__addUsers($id, $data);
        }

        if($data['exercise_ids'] && $data['end_times_exercise']){
            $data_exercise = array_combine($data['exercise_ids'], $data['end_times_exercise']);
            $modelExercise = VSModel::getInstance()->load($this, 'Exercise');
            $modelExercise->removeFromItem('class',$id);
            $modelExercise->addToItems('class',$id, $data_exercise);
        }
        $this->end();

        return true;
    }

    public function add($data = array()) {
         // Begining the transaction
         $this->start();
         parent::setNoCommit();
         $classId = parent::add($data);

         // Add teachers to class
         if($data['teacher_ids']) $this->__addTeachers($classId, $data['teacher_ids']);
         // Add lessons to class
         if($data['lesson_ids']) $this->__addLessons($classId, $data);

         // Add user to class
         if($data['user_ids']) $this->__addUsers($classId, $data);

         if($data['exercise_ids'] && $data['end_times_exercise']){

            $data_exercise = array_combine($data['exercise_ids'], $data['end_times_exercise']);
            $modelExercise = VSModel::getInstance()->load($this, "Exercise");
            $modelExercise->addToItems('class', $classId, $data_exercise);
         }
         
         $this->end();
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
         $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
         $elements['order'] = $this->_primaryKey.' desc';
         if(VSRequest::get('sort'))
            $elements['order'] = $this->_fieldPrefix.VSRequest::get('sort').' '.VSRequest::get('order');
        //  $elements['pagesize'] = ;
        $data     = $this->getPaging($elements);

        $classes = $this->parseEntities($data);
         //Load Teacher for class(need help upgrade this code to optimize)
        $modelUser = VSModel::getInstance()->load("User");
        foreach ($classes as $key => $value) {
            $idTeachers=$this->getTeacherById($value->getId());
            $teachers = $modelUser->getByIds($idTeachers);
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
        
        if(VSSetting::s(VSRequest::vs(0).'_has_related_user',0)
        && VSModule::checkInstall("User")) {
            $modelUser = VSModel::getInstance()->load("User");
            $idTeachers=$this->getTeacherById($class->getId());
            $teachers = $modelUser->getByIds($idTeachers);
            $class->addTeachers($teachers);

            $userIds=$this->getUserById($class->getId());
            $students = $modelUser->getByIds($userIds);
            $class->addStudents($students);
       }

        if(VSSetting::s(VSRequest::vs(0).'_has_related_lessons',0)) {
            $modelLesson= VSModel::getInstance()->load('Elearning');
            $lessons = $modelLesson->getByClassId($class->getId());
            $class->addLessons($lessons);
        }

        $modelExercise = VSModel::getInstance()->load($this, "Exercise");
        $exercise = $modelExercise->getExerciseObjects('class', array($class->getId()));
        $class->addExercises($exercise);
        
        return $class;
    }
      /**
     * get Teacher by class ID
     * @param idClass
     * @return array Id teacher
     */
     public function getTeacherById($classId){
        if (empty($classId)) {
            throw new VSExeption(__METHOD__ . " - Id class is empty");
        }

        $classId   = intval($classId);

        $sql = "SELECT a.". $this->_tcPrefix . "teacher_id FROM " . $this->_tcTableName . " a " .
        "WHERE " . $this->_tcPrefix . "class_id=? " .
        "ORDER BY a." . $this->_tcPrefix . "created_at DESC";
               
        $data = $this->query($sql, array($classId));
        
        $teachIds=array();
        foreach ($data as $key => $value) {
            $teachIds[]=$value['teachers_classes_teacher_id'];            
        }
        return $teachIds;
     }
     
    public function deleteLesson($classId = 0, $lessonId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $classId   = intval($classId);
        $lessonId   = intval($lessonId);

        $sql = "DELETE FROM " . $this->_clTableName . " " .
        "WHERE " . $this->_clPrefix . "class_id=? " .
        "AND " . $this->_clPrefix . "lesson_id=? ";
        

        $result = $this->query($sql, array($classId,$lessonId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
        }

        return true;
    }
    private function __deleteTeacher($classId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $classId   = intval($classId);

        $sql = "DELETE FROM " . $this->_tcTableName .
        " WHERE " . $this->_tcPrefix . "class_id=? " .
        

        $result = $this->query($sql, array($classId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
        }

        return true;
    }
     private function __addTeachers($classId, $teacher_ids=array()){

        if(empty($classId)) {
            $this->back();
            throw new VSException(__METHOD__." - Class id is empty");
        }

        // Start building mass insert query
        $data = array(
            $this->_tcPrefix . 'class_id' => $classId,
        );

        $arrValues = $arrBind = array();
        foreach ($teacher_ids as $id) {
            $data[$this->_tcPrefix . 'teacher_id']        = $id;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }
        
        $insertSql = 'INSERT INTO `' . $this->_tcTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add teachers to class error");
        }

        return true;
    }
    private function __addLessons($classId, $postData=array()){


        if(empty($classId)) {
            $this->back();
            throw new VSException(__METHOD__." - Class id is empty");
        }

        // Start building mass insert query
        $data = array(
            $this->_clPrefix . 'class_id' => $classId,
        );
        
        $arrValues = $arrBind = array();
        foreach ($postData['lesson_ids'] as $key => $id) {
            $data[$this->_clPrefix . 'lesson_id']        = $id;

            $date=$postData['start_times'][$key];
            if(!$date) $date=date('Y-m-d',0)." 00:00:00";
            else $date=$this->__formatDate($date);
            $data[$this->_clPrefix . 'start_time']        = $date;

            $date=$postData['end_times'][$key];
            if(!$date) $date=date('Y-m-d',0)." 00:00:00";
            else $date=$this->__formatDate($date);
            $data[$this->_clPrefix . 'end_time']        = $date;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?,?)';
        }
        $insertSql = 'INSERT INTO `' . $this->_clTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);


        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add lessions to class error");
        }

        return true;
    }

    private function __createEnrollCode($length,$skuClass=''){
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $enrollCode = '';
        if($number <= 0|| !is_numeric($number)) $number = 10;
        for ($i = 0; $i < $length; $i++) {
            $enrollCode .= $characters[rand(0, $charactersLength - 1)];
        }
        if($skuClass!='')
            return $skuClass.'-'.$enrollCode;
        return $enrollCode;
    }

    private function __addUsers($classId, $postData=array()){
        if(empty($classId)) {
            $this->back();
            throw new VSException(__METHOD__." - Class id is empty");
        }
        // Start building mass insert query
        $data = array(
            $this->_ucPrefix . 'class_id' => $classId,
        );

        $arrValues = $arrBind = array();
        foreach ($postData['user_ids'] as $key => $id) {
            $data[$this->_ucPrefix . 'user_id']        = $id;
            $data[$this->_ucPrefix . 'status']        = 1;
            $data[$this->_ucPrefix . 'is_enrolled']        = 0;
            $data[$this->_ucPrefix . 'enroll_code']        = $this->__createEnrollCode(6,$postData['sku']);

            $date=$postData['limit_time'][$id];
            if(!$date) $date=date('Y-m-d',0)." 00:00:00";
            else $date=$this->__formatDate($date);
            $data[$this->_ucPrefix . 'limit_time']        = $date;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?,?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_ucTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add user to class error");
        }
        return true;

    }

    private function __deleteUser($classId = 0)
    {
        if (empty($classId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $classId   = intval($classId);

        $sql = "DELETE FROM " . $this->_ucTableName .
        " WHERE " . $this->_ucPrefix . "class_id=? ";

        $result = $this->query($sql, array($classId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
        }
        return true;
    }


    public function deleteUser($classId = 0, $userId = 0){
       if (empty($classId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $classId   = intval($classId);
        $userId   = intval($userId);

        $sql = "DELETE FROM " . $this->_ucTableName . " " .
        "WHERE " . $this->_ucPrefix . "class_id=? " .
        "AND " . $this->_ucPrefix . "user_id=? ";
        

        $result = $this->query($sql, array($classId,$userId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting usre class error. Query: " . $sql);
        }

        return true; 
    }

    public function getUserById($classId){
        if (empty($classId)) {
            throw new VSExeption(__METHOD__ . " - Id class is empty");
        }

        $classId   = intval($classId);

        $sql = "SELECT a.". $this->_ucPrefix . "user_id FROM " . $this->_ucTableName . " a " .
        "WHERE " . $this->_ucPrefix . "class_id=? " .
        "ORDER BY a." . $this->_ucPrefix . "created_at DESC";
               
        $data = $this->query($sql, array($classId));
        
        $userIds=array();
        foreach ($data as $key => $value) {
            $userIds[]=$value['users_classes_user_id'];        
        }
        return $userIds;
    }

    public function getLimitUsers($classId,$userIds=array()){
        if(empty($classId) || empty($userIds)){
            throw new VSException(__METHOD__ . "Class id or User id is empty");
        }
        $sqlString = 'SELECT a.'. $this->_ucPrefix .'user_id, a.'.$this->_ucPrefix.'limit_time FROM '. $this->_ucTableName . ' AS a ' . 
        "WHERE " .$this->_ucPrefix. "class_id=?  AND " . $this->_ucPrefix .'user_id in('.VSString::implode(", ", $userIds) .')' ;
        
        $data = $this->query($sqlString, array($classId));
        $limits=array();
        foreach ($data as $key => $value) {
            $limits[$value['users_classes_user_id']]=$value['users_classes_limit_time'];        
        }
        return $limits;
    }

    public function getEnrollUsers($classId, $userIds=array()){
        if(empty($classId) || empty($userIds)){
            throw new VSException(__METHOD__ . "Class id or User id is empty");
        }
        $sqlString = 'SELECT a.'. $this->_ucPrefix .'user_id, a.'.$this->_ucPrefix.'enroll_code FROM '. $this->_ucTableName . ' AS a ' . 
        "WHERE " .$this->_ucPrefix. "class_id=?  AND " . $this->_ucPrefix .'user_id in('.VSString::implode(", ", $userIds) .')' ;
        
        $data = $this->query($sqlString, array($classId));
        $enroll_code=array();
        foreach ($data as $key => $value) {
            $enroll_code[$value['users_classes_user_id']]=$value['users_classes_enroll_code'];        
        }
        return $enroll_code;
    }

    private function __formatDate($date){
        $dt = VSDatetime::createFromFormat('d/m/Y',$date); 
        return $dt->format('Y-m-d');
    }

    public function getClassOfUser(VSUserEntity $user){
        $sqlString = "SELECT cl.* FROM " . $this->_tableName ." AS cl LEFT JOIN " . $this->_ucTableName . " AS uc ON cl." . $this->_fieldPrefix . "id = uc." . $this->_ucPrefix . "class_id WHERE uc." . $this->_ucPrefix . "user_id =" . $user->getId();
        $data = $this->query($sqlString);
        
        $class = array();
        foreach ($data as $row) {
            $item=$this->parseEntity($row);
            $class[$item->getId()]=$item;
        }
        return $class;
    }

    //get status user Enrolled
    public function isEnrolled(VSUserEntity $user, VSElearningClassEntity $class){
        $sqlString = "SELECT " . $this->_ucPrefix ."is_enrolled FROM " . $this->_ucTableName . " WHERE " . $this->_ucPrefix . "user_id = " .$user->getId() . " AND " . $this->_ucPrefix ."class_id = " . $class->getId() ." LIMIT 1";
        $data = $this->query($sqlString);
        $enrolled = current($data)['users_classes_is_enrolled'];
        if(!$enrolled) return false;

        return true; 
    }

    //check Enrolled input

    public function checkInputEnrolled(VSUserEntity $user, VSElearningClassEntity $class, $code){
        $sqlString = "SELECT * FROM " . $this->_ucTableName . " WHERE " . $this->_ucPrefix . "user_id = " .$user->getId() . " AND " . $this->_ucPrefix ."class_id = " . $class->getId() ." AND " . $this->_ucPrefix . "enroll_code ='$code'  LIMIT 1";
        $data = $this->query($sqlString);
        if(count($data)){
            //updata status Enroll
            $sql = "UPDATE " . $this->_ucTableName . " SET " . $this->_ucPrefix ."is_enrolled =1 WHERE " . $this->_ucPrefix ."user_id=? AND " . $this->_ucPrefix . "class_id =? AND " . $this->_ucPrefix . "enroll_code =" . '?';

            $data = $this->query($sql, array($user->getId(), $class->getId(), $code));  
            return true;
        }
        return false;    
    }

}
