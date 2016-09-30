<?php
/**
 * Class VSEventModel
 */

class VSEventModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'events';
    protected $_primaryKey = 'events_id';
    protected $_fieldPrefix    = 'events_';
    private $__objectsTableName    = TABLE_PREFIX . 'events_objects';
    private $__objectsFieldPrefix  = 'events_objects_';
    private $__codesObjectsTableName    = TABLE_PREFIX . 'codes_objects';
    private $__codesObjectsFieldPrefix  = 'codes_objects_';
    protected $_events = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSEventEntity');
    }
    
    public function getAll()
    {
        $elements = array();
       
        $elements['order'] = $this->_fieldPrefix . 'created_at DESC';
        
        $data     = $this->getPaging($elements);

        $events = array();
        foreach ($data as $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $events[$item->getId()] = $item;
        }
        return $events;
    }
    //get all object link to event by eventId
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
                        $this->__objectsFieldPrefix.'event_id'=>$itemId,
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
        if (empty($data[$this->_fieldPrefix . 'start_date'])) {
            $datetime = date("Y-m-d H:i:s", time());
        } else {
            $inputDatetime = $data[$this->_fieldPrefix . 'start_date'] . " " . $data[$this->_fieldPrefix.'start_time'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }
        $data[$this->_fieldPrefix . 'start_day'] = $datetime;

        // Proccess end time
        if (empty($data[$this->_fieldPrefix . 'end_date'])) {
            $datetime = date("Y-m-d H:i:s", time());
        } else {
            $inputDatetime = $data[$this->_fieldPrefix . 'end_date'] . " " . $data[$this->_fieldPrefix.'end_time'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }
        $data[$this->_fieldPrefix . 'end_day'] = $datetime;

        $itemId = parent::add($data);

        return $itemId;
    }
    
    public function edit($id,$data = array())
    {
        // Proccess start time
        if (empty($data[$this->_fieldPrefix . 'start_date'])) {
            $datetime = date("Y-m-d H:i:s", time());
        } else {
            $inputDatetime = $data[$this->_fieldPrefix . 'start_date'] . " " . $data[$this->_fieldPrefix.'start_time'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }
        $data[$this->_fieldPrefix . 'start_day'] = $datetime;

        // Proccess end time
        if (empty($data[$this->_fieldPrefix . 'end_date'])) {
            $datetime = date("Y-m-d H:i:s", time());
        } else {
            $inputDatetime = $data[$this->_fieldPrefix . 'end_date'] . " " . $data[$this->_fieldPrefix.'end_time'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }
        $data[$this->_fieldPrefix . 'end_day'] = $datetime;

        $itemId = parent::edit($id,$data);

        return $itemId;
    }
    //###########  Add  event_object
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
        $this->__objectsFieldPrefix . 'object_type = ? AND ' . $this->__objectsFieldPrefix . 'event_id= ?';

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
                $this->__objectsFieldPrefix . 'event_id'     => $itemId,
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
