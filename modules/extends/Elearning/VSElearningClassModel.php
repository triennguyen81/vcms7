<?php
/**
 * Class VSElearningClassModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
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


     //protected $_multipleCategory = true;

     public function add($data = array()) {
         // Begining the transaction
         $this->start();
         parent::setNoCommit();
         $classId = parent::add($data);

         // Add teachers to class
         $this->__addTeachers($classId, $data['teacher_ids']);
         // Add lessons to class
         $this->__addLessons($classId, $data);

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
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;

         $data     = $this->getPaging($elements);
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
        
        if(VSSetting::s(VSRequest::vs(0).'_has_related_user',0)
        && VSModule::checkInstall("User")) {
            $modelUser = VSModel::getInstance()->load("User");
            $ids=$this->getTeacherById($class->getId());
            $users = $modelUser->getByIds($ids);
            $class->addTeachers($users);
       }
        if(VSSetting::s(VSRequest::vs(0).'_has_related_lessons',0)) {
            $modelLesson= VSModel::getInstance()->load('Elearning');
            $lessons = $modelLesson->getByClassId($class->getId());
            $class->addLessons($lessons);
        }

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
            foreach ($value as $key => $vl) {
               $teachIds[]=$vl;
            }
        }
        return $teachIds;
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
            $data[$this->_clPrefix . 'start_time']        = $this->__formatDate($postData['start_times'][$key]);
            $data[$this->_clPrefix . 'end_time']        = $this->__formatDate($postData['end_times'][$key]);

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
    private function __formatDate($date){
        $dt = VSDatetime::createFromFormat('d/m/Y',$date); 
        return $dt->format('Y-m-d');
    }
}
