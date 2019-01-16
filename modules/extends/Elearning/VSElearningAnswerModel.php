<?php
/**
 * Class VSElearningAnswerModel
 * @category Module
 * @package Elearning
 * @author Spider (Thanh Tung) <tung.lct@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSElearningAnswerModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'answers';
     protected $_primaryKey     = 'answers_id';
     protected $_fieldPrefix    = 'answers_';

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


     /**
     * GetItem
     * @param  integer $itemId
     * @param boolean $reload reload item (query db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $answer = parent::getItem($itemId, $reload);        
        
        return $answer;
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

         $data     = $this->getPagingData($elements);
         $answers = $this->parseEntities($data);

         return $answers;
    }

    public function getByObjects($object, $objectId=array()){

        $sqtString = "SELECT e.* FROM " . $this->_tableName . ' AS e ' . 
        ' WHERE e.' . $this->_fieldPrefix . "object_id in (" . VSString::implode(",", $objectId) . ") AND " . $this->_fieldPrefix ."object_type=?".
         "ORDER BY e." . $this->_fieldPrefix . "created_at DESC";        
        $data = $this->query($sqtString, array($object));
        $answers=array();
        foreach ($data as $row) {
            $item=$this->parseEntity($row);
            $answers[$item->getId()]=$item;
        }

        return $answers;
    }   
}
