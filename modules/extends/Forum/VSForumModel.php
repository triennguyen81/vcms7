<?php
/**
 * Class VSForumModel
 */

class VSForumModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'topics';
    protected $_primaryKey     = 'topics_id';
    protected $_fieldPrefix    = 'topics_';
    protected $_entityHasParents = true;
    
    protected $_categoryObjectTable = TABLE_PREFIX.'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

    protected $_coTableName      = TABLE_PREFIX . 'comments';     
    protected $_coPrefix    = 'comments_';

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
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($filters) {
        if (isset($filters['category'])) {
             if (is_numeric($filters['category'])) {
                 return $this->getByCategory($filters['category']);
             }
         }

         $elements = array();
         $where    = array();
         if (isset($filters['active']) && $filters['active'] === true) {
             $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         }

         $elements['where'] = $where;

         $data     = $this->getPaging($elements);
         $lessons  = $this->parseEntities($data);

         return $lessons;
    }
}
