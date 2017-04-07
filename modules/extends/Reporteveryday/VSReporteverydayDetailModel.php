<?php
/**
 * Class VSElearningExerciseModel
 * @category Module
 * @package Elearning
 * @author Spider (Thanh Tung) <tung.lct@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSReporteverydayDetailModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'reporteveryday_details';
     protected $_primaryKey     = 'reporteveryday_details_id';
     protected $_fieldPrefix    = 'reporteveryday_details_';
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
         $reportDetail = $this->parseEntities($data);
         return $reportDetail;
    }

    public function addToItems($reportId = 0, $productArray = array())
    {
        if (empty($reportId)) {
            throw new VSException(__METHOD__ . " - Store id cannot be empty ");
        }

        // If product' ids is empty, nothing to do next
        if (empty($productArray) || !is_array($productArray)) {
            return;
        }

        // Start building mass insert query
        $dataInsert = array(
            $this->_fieldPrefix . 'reporteveryday_id' => $reportId,
        );

        $arrValues = $arrBind = array();
        foreach ($productArray['product'] as $key=>$val ) {
            if($productArray['quantity' . $val]){
                $dataInsert[$this->_fieldPrefix . 'product_id'] = intval($val);
                $dataInsert[$this->_fieldPrefix . 'quantity'] = $productArray['quantity' . $val];

                $dataInsert[$this->_fieldPrefix . 'quantity_require'] = $productArray['quantity_require' . $val];
                $dataInsert[$this->_fieldPrefix . 'price'] = $productArray['price' . $val];
                $dataInsert[$this->_fieldPrefix . 'report_at'] = $productArray['report_at'];
                $arrValues = array_merge(array_values($dataInsert), $arrValues);
                $arrBind[] = '(?,?,?,?,?,?)';
            }
        }

        $insertSql = 'INSERT INTO ' . $this->_tableName . ' ' .
        '(' . VSDatabase::getColumnString('', array_keys($dataInsert)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add reporteveryday detail error");
        }
        return true;
    }

    public function removeItem($reportId = 0) {
        if(empty($reportId)) {
            throw new VSException(__METHOD__." - report id is empty");
        }
        $sqlString = "DELETE FROM " . $this->_tableName . " WHERE " . $this->_fieldPrefix ."reporteveryday_id=?";
            $arr_value = array($reportId);
        
        $result = $this->query($sqlString, $arr_value);
        if($result===false) {
            throw new VSException(__METHOD__." - Remove reportevereday detail error");
        }
        return true;
    }

    public function getStoreProduct($reportId){

        $sqlString = "SELECT rd.* FROM " . $this->_tableName . ' AS rp ' .  
        ' WHERE rp.' . $this->_fieldPrefix . "reporteveryday_id =?";
        
        $data = $this->query($sqlString, array($reportId));
        $reportDetail =array();
        foreach ($data as $row) {
            $item=$this->parseEntity($row);
            $reportDetail[$item->getId()]=$item;
        }
        return $reportDetail;
    }

    public function getListPriceProduct($filters = array()){
        $sqlQuery = "SELECT rd.reporteveryday_details_id AS detail_id, rd.reporteveryday_details_product_id AS product_id, rd.reporteveryday_details_price AS price, rd.reporteveryday_details_report_at AS report_at FROM " . $this->_tableName . " AS rd INNER JOIN " . TABLE_PREFIX . "reporteverydays AS r  ON rd." . $this->_fieldPrefix . "reporteveryday_id = r.reporteverydays_id";

        $condition = array();
        if(!empty($filters['store'])){
            $condition[] = "r.reporteverydays_stores_id IN (" . VSString::implode(",", $filters['store']) . ")"; 
        }

        if(!empty($filters['from'])){
            $condition[] = "r.reporteverydays_report_at >='". $filters['from'] . "'";
        }

        if(!empty($filters['to'])){
            $condition[] = "r.reporteverydays_report_at <='" . $filters['to']. "'";
        }

        $orderBy = 'ORDER BY rd.' . $this->_fieldPrefix . 'product_id ASC,' . ' rd.' . $this->_fieldPrefix .'report_at ASC';
        $sqlQuery .= " WHERE " . VSString::implode(" AND ", $condition) . " " . $orderBy;
        $listPriceProduct = $this->Query($sqlQuery);

        return $listPriceProduct;
    }

}
