<?php
/**
 * Class VSStoreTargetModel
 * @category Module
 * @package Store
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
 */

class VSStoreTargetModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'store_targets';
     protected $_primaryKey     = 'store_targets_id';
     protected $_fieldPrefix    = 'store_targets_';

     protected $modelTargetWeekdays = null;

     public function countByStoreId($storeId = 0) {
         return $this->count($this->_fieldPrefix.'store_id='.intval($storeId));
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
         $this->modelTargetWeekdays = VSModel::getInstance()->load($this,'TargetWeekdays');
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
            throw new VSException(__METHOD__ . ' - Store id cannot be empty ');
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
            throw new VSException(__METHOD__.' - Add store product error');
        }
        return true;
    }

    public function removeItem($storeId = 0) {
        if(empty($storeId)) {
            throw new VSException(__METHOD__.' - store id is empty');
        }
        $sqlString = 'DELETE FROM ' . $this->_tableName . ' WHERE ' . $this->_fieldPrefix .'store_id=?';
            $arr_value = array($storeId);

        $result = $this->query($sqlString, $arr_value);
        if($result===false) {
            throw new VSException(__METHOD__.' - Remove store error');
        }
        return true;
    }

    /**
     * Get target by store.
     * @param  VSStoreEntity $store
     * @return VSStoreTargetEntity
     */
    public function getLastByStore(VSStoreEntity $store) {
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'store_id' => $store->getId()
        ),'ORDER BY '.$this->_fieldPrefix.'time DESC LIMIT 0,1');

        $target = $this->parseEntity(VSArray::first($data));
        $productTargets = $this->modelTargetWeekdays->getByTarget($target);
        $target->addProductTargets($productTargets);

        return $target;
    }
}
