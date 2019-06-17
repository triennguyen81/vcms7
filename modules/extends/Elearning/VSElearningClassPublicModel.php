<?php
/**
 * Class VSElearningClassPublicModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningClassPublicModel extends VSModelPublic {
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

    /**
     * GetItem
     * @param  integer $itemId
     * @param boolean $reload reload item (query db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $class = parent::getItem($itemId, $reload);
        if($class->getStatus() == 0) {
            throw new VSException(
                'Lớp học này đã bị khóa. Vui lòng liên hệ với Quản trị viên.',
                'elearning_class_disabled'
            );
        }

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

    public function getByUser(VSUserEntity $user) {
        $sql = 'SELECT c.* FROM '.$this->_tableUserClass.' uc
            LEFT JOIN '.$this->_tableName.' c
                ON c.'.$this->_primaryKey.' = uc.'.$this->_prefixUserClass.'class_id
            WHERE '.$this->_prefixUserClass.'user_id = '.$user->getId().'
                AND '.$this->_fieldPrefix.'status = 1
            ORDER BY '.$this->_prefixUserClass.'limit_time';

        $data = $this->query($sql);

        return $this->parseEntities($data);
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

     public function getAll($filters = [])
     {
         $sql = 'SELECT * FROM '.$this->_tableName;
         // Initilize conditions
         $conditions = [
             $this->_fieldPrefix.'status' => 1
         ];

         if(!empty($conditions)) $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);

         $limit = VSSetting::s('elearning_public_class_limit', 12);
         if (!empty($filters['limit'])) {
             $limit = $filters['limit'];
         }

         $paging = false;
         if (!empty($filters['paging'])) {
             $paging = $filters['paging'];
         }

         $order = 'ORDER BY '.$this->_fieldPrefix.'created_at DESC, '.$this->_fieldPrefix.'register_time';
         $sql .= ' ' . $order;

         $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

         return $this->parseEntities($data);
     }
}
