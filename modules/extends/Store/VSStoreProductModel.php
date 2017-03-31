<?php
/**
 * Class VSElearningExerciseModel
 * @category Module
 * @package Elearning
 * @author Spider (Thanh Tung) <tung.lct@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSStoreProductModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'store_product';
     protected $_primaryKey     = 'store_product_id';
     protected $_fieldPrefix    = 'store_product_';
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

    public function getAll($active = false)
    {
        $elements = array();
         $data     = $this->getPaging($elements);
         $exercises = $this->parseEntities($data);
         return $exercises;
    }

    public function addToItems($storeId = 0, $productArray = array())
    {
        if (empty($storeId)) {
            throw new VSException(__METHOD__ . " - Store id cannot be empty ");
        }

        // If product' ids is empty, nothing to do next
        if (empty($productArray) || !is_array($productArray)) {
            return;
        }

        // Start building mass insert query
        $dataInsert = array(
            $this->_fieldPrefix . 'store_id' => $storeId,
        );

        $arrValues = $arrBind = array();
        foreach ($productArray['product'] as $key=>$val ) {
            
            $dataInsert[$this->_fieldPrefix . 'product_id'] = intval($val);
            $dataInsert[$this->_fieldPrefix . 'monday'] = $productArray['monday' . $val];

            $dataInsert[$this->_fieldPrefix . 'tuesday'] = $productArray['tuesday' . $val];
            $dataInsert[$this->_fieldPrefix . 'wednesday'] = $productArray['wednesday' . $val];

            $dataInsert[$this->_fieldPrefix . 'thursday'] = $productArray['thursday' . $val];

            $dataInsert[$this->_fieldPrefix . 'friday'] = $productArray['friday' . $val];

            $dataInsert[$this->_fieldPrefix . 'saturday'] = $productArray['saturday' . $val];

            $dataInsert[$this->_fieldPrefix . 'sunday'] = $productArray['sunday' . $val];
            $arrValues = array_merge(array_values($dataInsert), $arrValues);
            $arrBind[] = '(?,?,?,?,?,?,?,?,?)';
        }

        $insertSql = 'INSERT INTO ' . $this->_tableName . ' ' .
        '(' . VSDatabase::getColumnString('', array_keys($dataInsert)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add store product error");
        }
        return true;
    }

    public function removeItem($storeId = 0) {
        if(empty($storeId)) {
            throw new VSException(__METHOD__." - store id is empty");
        }
        $sqlString = "DELETE FROM " . $this->_tableName . " WHERE " . $this->_fieldPrefix ."store_id=?";
            $arr_value = array($storeId);
        
        $result = $this->query($sqlString, $arr_value);
        if($result===false) {
            throw new VSException(__METHOD__." - Remove store error");
        }
        return true;
    }

    public function getStoreProduct($storeId){

        $sqlString = "SELECT sp.* FROM " . $this->_tableName . ' AS sp ' .  
        ' WHERE sp.' . $this->_fieldPrefix . "store_id=?";
        
        $data = $this->query($sqlString, array($storeId));
        $storeProduct=array();
        foreach ($data as $row) {
            $item=$this->parseEntity($row);
            $storeProduct[$item->getProductId()]=$item;
        }
        return $storeProduct;
    }   
}
