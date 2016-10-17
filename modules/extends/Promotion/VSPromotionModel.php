<?php
/**
 * Class VSPromotionModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require 'VSPromotionType.php';

class VSPromotionModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'promotions';
    protected $_primaryKey = 'promotions_id';
    protected $_fieldPrefix    = 'promotions_';
    private $__objectsTableName    = TABLE_PREFIX . 'promotions_objects';
    private $__objectsFieldPrefix  = 'promotions_objects_';
    private $__codesObjectsTableName    = TABLE_PREFIX . 'codes_objects';
    private $__codesObjectsFieldPrefix  = 'codes_objects_';
    protected $_promotions = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPromotionEntity');
    }

    public function getAll()
    {
        $elements = array();

        $elements['order'] = $this->_fieldPrefix . 'created_at DESC';

        $data     = $this->getPaging($elements);

        $promotions = array();
        foreach ($data as $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $promotions[$item->getId()] = $item;
        }
        return $promotions;
    }
    //get all object link to promotion by promotionId
    public function getObjectById($obj,$id)
    {

        if (empty($obj) || empty($id)) {
            VSDebug::logError('Get Object Error: object or itemId is empty.');
            return array();
        }

        // Identify class name
        if (is_object($obj)) {
            $className = get_class($obj);
        } else {
            $className = $obj;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($id);



        $list = $this->get(
                    array($this->__objectsFieldPrefix.'object_id'),
                    array(
                        $this->__objectsFieldPrefix.'promotion_id'=>$itemId,
                        $this->__objectsFieldPrefix.'object_type'=>$moduleName,
                    ),'',$this->__objectsTableName
                );
        $data = array();

        foreach ($list as $v) {
            $data[] = $v[$this->__objectsFieldPrefix.'object_id'];
        }

        return $data;
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     * @author lifegood (Tony Tèo)
     */
    public function add($data = array())
    {
        // Proccess start time
        $datetime = $data[$this->_fieldPrefix . 'start_date'] . " " . $data[$this->_fieldPrefix.'start_time'] . ":00";
        $data[$this->_fieldPrefix . 'start_day'] = date("Y-m-d H:i:s",strtotime(str_replace("/", "-", $datetime)));
        // Proccess end time
        $datetime = $data[$this->_fieldPrefix . 'end_date'] . " " . $data[$this->_fieldPrefix.'end_time'] . ":00";
        $data[$this->_fieldPrefix . 'end_day'] = date("Y-m-d H:i:s",strtotime(str_replace("/", "-", $datetime)));

        $itemId = parent::add($data);

        return $itemId;
    }

    public function edit($id,$data = array())
    {
        // Proccess start time
        $datetime = $data[$this->_fieldPrefix . 'start_date'] . " " . $data[$this->_fieldPrefix.'start_time'] . ":00";
        $data[$this->_fieldPrefix . 'start_day'] = date("Y-m-d H:i:s",strtotime(str_replace("/", "-", $datetime)));
        // Proccess end time
        $datetime = $data[$this->_fieldPrefix . 'end_date'] . " " . $data[$this->_fieldPrefix.'end_time'] . ":00";
        $data[$this->_fieldPrefix . 'end_day'] = date("Y-m-d H:i:s",strtotime(str_replace("/", "-", $datetime)));

        $itemId = parent::edit($id,$data);

        return $itemId;
    }
    //###########  Add  promotion_object
    public function addObjects($object, $itemId, $listObject = array())
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Add product object error: object or itemId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);

        // Beginning transaction
        $this->start();

        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->__objectsTableName . '` WHERE ' .
        $this->__objectsFieldPrefix . 'object_type = ? AND ' . $this->__objectsFieldPrefix . 'promotion_id= ?';

        $result = $this->query($deleteSql, array($moduleName, $itemId));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add product object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($listObject)) {
            // Start building mass insert query
            $data = array(
                $this->__objectsFieldPrefix . 'object_type' => $moduleName,
                $this->__objectsFieldPrefix . 'promotion_id'     => $itemId,
            );
            $arrValues = $arrBind = array();
            foreach ($listObject as $objId) {
                $data[$this->__objectsFieldPrefix . 'object_id'] = intval($objId);

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?)';
            }

            $insertSql = 'INSERT INTO `' . $this->__objectsTableName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($listObject, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }
    //######### Add codes_objects------------------
    public function addCodesObjects($object, $codeId, $objId)
    {
        if (empty($object) || empty($codeId) || empty($objId)) {
            VSDebug::logError('Add product object error: object or itemId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        // Beginning transaction
        $this->start();

        if (!empty($object)) {
            // Start building mass insert query
            $data = array(
                $this->__codesObjectsFieldPrefix . 'object_type' => $moduleName,
                $this->__codesObjectsFieldPrefix . 'object_id'     => $objId,
                $this->__codesObjectsFieldPrefix . 'code_id'     => $codeId,
            );
            $arrValues = $arrBind = array();
            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';

            $insertSql = 'INSERT INTO `' . $this->__codesObjectsTableName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($listObject, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }
}
