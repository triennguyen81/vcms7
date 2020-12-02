<?php
/**
 * Class VSFormbuilderModel
 * @category Module
 * @package Formbuilder
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */

class VSFaqsModel extends VSModelBackend {
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'faqs';
    protected $_primaryKey  = 'faqs_id';
    protected $_fieldPrefix = 'faqs_';
    protected $_tableObject = TABLE_PREFIX . 'faqs_objects';
    protected $_objectPrefix = 'faqs_objects_';
    /**
     * GetInstance
     * @return $__instance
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
        $this->modelQuestion = VSModel::load($this,'Question');
    }
    public function getAll()
    {
        $data     = $this->getPagingData($elements);
        $items = $this->parseEntities($data);
        return $items;
    }
    public function loadItems($faqs = null)
    {
        $items = $this->modelQuestion->getByObjectId($faqs->getId());
        $faqs->setItems($items);
        return $items;
    }
    
    public function getItem($id = 0, $reload= false)
    {
        $item = parent::getItem($id);
        $this->loadItems($item);
        return $item;
    }
    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $conditions = [];
        $conditions[] = $this->_fieldPrefix . 'name LIKE ' . $this->doQuote('%' . $keyword . '%');
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }
    public function addObject($object = null, $objectId = 0, $faqsId)
    {
        // No need to do anything if there is no id.
        if (empty($faqsId)) {
            return;
        }
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);
        if ($this->checkObject($object,$objectId)) {
            $this->updateObject($moduleName,$objectId,$faqsId);
            return true;
        }
        // Start building mass insert query
        $data = array(
            $this->_objectPrefix . 'object_id' => $objectId,
            $this->_objectPrefix . 'object_type' => $moduleName,
        );

        $arrValues = $arrBind = [];
            $data[$this->_objectPrefix . 'faqs_id'] = intval($faqsId);

            $arrValues = array_merge(array_values($data), $arrValues);

        $insertSql = 'INSERT INTO `' . $this->_tableObject . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES(?,?,?)';

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Add faqs to object error. SQL: ' . $insertSql);
        }

        return true;
    }
    public function loadByObject($object , $objectId)
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }
        $moduleName = VSModule::parseName($object);
        $sql = "SELECT f.* FROM " . $this->_tableName . " f INNER JOIN " . $this->_tableObject . 
        " o ON f." . $this->_fieldPrefix . "id = o." . $this->_objectPrefix . "faqs_id 
        WHERE o." . $this->_objectPrefix . "object_id = " . $objectId . 
        ' AND o.' . $this->_objectPrefix . 'object_type = '. $this->doQuote($moduleName);
        $data = $this->query($sql);
        $item = $this->parseEntity(VSArray::first($data));
        return $item;
    }
    public function updateObject($object = null, $objectId = 0, $faqsId)
    {
        // No need to do anything if there is no id.
        if (empty($faqsId)) {
            return;
        }
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);

        $updateSql = "UPDATE " . $this->_tableObject . " SET " . $this->_objectPrefix . "faqs_id = " . $faqsId . 
        " WHERE " .$this->_objectPrefix . 'object_id = ' . $objectId . " AND " . $this->_objectPrefix . 'object_type = ' . $this->doQuote($moduleName);

        $result = $this->query($updateSql);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Add faqs to object error. SQL: ' . $insertSql);
        }

        return true;
    }
    public function checkObject($object = null, $objectId = 0)
    {
        // No need to do anything if there is no id.
        
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);
        $where = $this->_objectPrefix . 'object_id = ' . $objectId . " AND " . $this->_objectPrefix . 'object_type = ' . $this->doQuote($moduleName);
        $result = $this->count($where, $this->_tableObject);
        return $result;
    }
}
