<?php
/**
 * Class VSBusinessModel
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2, Business 1.0
 */

class VSBusinessModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'businesses';
    protected $_primaryKey  = 'businesses_id';
    protected $_fieldPrefix = 'businesses_';

    protected $_tableObject  = TABLE_PREFIX . 'businesses_objects';
    protected $_prefixObject = 'businesses_objects_';
    protected $_businessId   = 'business_id';

    protected $_useCategory = true;

    /**
     * Delete related products with specified list of id of an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId   - Id of object that has related products.
     * @param  array   $productIds - List of related product's id to delete.
     * @return boolean             - Result of deleting.
     */
    public function deleteRelated($object = null, $objectId = 0, $businessIds = [])
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        $sql = 'DELETE FROM ' . $this->_tableObject . ' ' .
        'WHERE ' . $this->_prefixObject . 'object_type=? ' .
        'AND ' . $this->_prefixObject . 'object_id=? ';

        if (!empty($businessIds)) {
            $sql .= 'AND ' . $this->_prefixObject . $this->_businessId . ' IN (' . VSString::implode(',', $businessIds) . ')';
        }

        $result = $this->query($sql, [$moduleName, $objectId]);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }

        return true;
    }

    /**
     * Get related articles of an object.
     * @param  mixed  $object   - String of object name or instance of object.
     * @param  integer $objectId
     * @return array - List of VSArticleEntity
     */
    public function loadByObject($object = null, $objectId = 0)
    {
        if (empty($object)) {
            throw new VSExeption(__METHOD__ . ' - Object is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);
        if (is_string($object) && empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object id is empty');
        } else {
            $objectId = $object->getId();
        }

        $sql = 'SELECT b.* FROM ' . $this->_tableName . ' b
            LEFT JOIN ' . $this->_tableObject . ' o
            ON b.' . $this->_primaryKey . ' = o.' . $this->_prefixObject . $this->_businessId . '
            WHERE o.' . $this->_prefixObject . 'object_type = ' . $this->doQuote($moduleName) . '
            AND o.' . $this->_prefixObject . 'object_id = ' . $objectId . '
            ORDER BY b.' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql);

        $businesses = $this->parseEntities($data);

        $object->addBusinesses($businesses);

        return $businesses;
    }

    /**
     * Add list of businesses to an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId     - Object id.
     * @param  array   $businessIds - List id of products.
     */
    public function addToObject($object = null, $objectId = 0, $businessIds = [])
    {
        // No need to do anything if there is no id.
        if (empty($businessIds)) {
            return;
        }

        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        // Start building mass insert query
        $data = array(
            $this->_prefixObject . 'object_id'   => $objectId,
            $this->_prefixObject . 'object_type' => $moduleName,
        );

        $arrValues = $arrBind = [];
        foreach ($businessIds as $businessId) {
            $data[$this->_prefixObject . $this->_businessId] = intval($businessId);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableObject . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Add article to object error. SQL: ' . $insertSql);
        }

        return true;
    }

    /**
     * Overwrite method of VSModel::getItem().
     * @param  integer $businessId
     * @param  boolean $reload
     * @return VSBusinessEntity
     */
    public function getItem($businessId = 0, $reload = false)
    {
        $business = parent::getItem($businessId);
        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s('business_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $modelLocation->loadByObject($business);
        }
        $serviceModel = VSModel::load($this,'Service');
        $serviceModel->loadByBusiness($business);
        return $business;
    }
    /**
     * Overwrite method of VSModelBackend::edit().
     * @param  integer $businessId
     * @param  array   $data
     * @return VSBusinessEntity
     */
    public function edit($businessId = 0, $data = [],$option =[])
    {
        $business = parent::edit($businessId, $data);

        // Location
        if (VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $location      = $modelLocation->addObject($business, $data['location']);

            parent::updateField($businessId, 'address', $location->getFullAddress());
        }

        return $business;
    }

    /**
     * Overwrite method of VSModelBackend::add().
     * @param  array $data
     */
    public function add($data = [], $option ='')
    {
        $language     = VSLanguageBackend::getInstance()->getContentLanguage();
        $data['lang'] = $language->getCode();
        $businessId   = parent::add($data);

        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s('business_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $business      = $this->getItem($businessId);

            $location = $modelLocation->addObject($business, $data['location']);

            parent::updateField($businessId, 'address', $location->getFullAddress());
        }
        foreach ($data['services'] as  $value) {
            $this->addToObject('Service', $value, [$businessId]);
        }
        return $businessId;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions   = [];
        $conditions[] = $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        $isSearch = false;
        if (isset($filters['search']) && !empty($filters['search'])) {
            $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'name, ' . $this->_fieldPrefix . 'short_name, ' . $this->_fieldPrefix . 'english_name) ' .
            'AGAINST(' . $this->doQuote($filters['search']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        if (!empty($filters['ignore_ids'])) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        $limit = VSSetting::s('business_admin_pagesize', 20);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        // Sorting
        // Default sort
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $order = ' ORDER BY ' . $this->_fieldPrefix . 'order DESC, ' . $this->_primaryKey . ' DESC';
            if (!empty($filters['sort'])) {
                $orderString = '';
                foreach ($filters['sort'] as $field => $type) {
                    if ($this->_entity->hasField($field)) {
                        $orderString .= $this->_fieldPrefix . $field . ' ' . $type . ',';
                    }
                }

                if (!empty($orderString)) {
                    $order = ' ORDER BY ' . trim($orderString, ',');
                }
            }
        }

        $sql .= $order;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $businesses = $this->parseEntities($data);

        return $businesses;
    }
    public function removeObject($object = '', $objectId =0, $businessId)
    {
        $sql = "DELETE FROM " . $this->_tableObject . " WHERE " . $this->_prefixObject . 'object_type = ' . 
                $this->doQuote($object) . " AND " . $this->_prefixObject . "object_id = " . $objectId . 
                " AND " . $this->_prefixObject . "business_id = " . $businessId;
        $this->query($sql);
        return;
    }
    public function suggest($keyword = '', $ignoreIds = '', $limit = 20)
    {
        $conditions = [];
        $conditions[] = $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        $conditions[] = $this->_fieldPrefix . 'name LIKE ' . $this->doQuote('%' . $keyword . '%');
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }
    public function getByName($name = '')
    {
        $conditions = [];
        $conditions[] = $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        $conditions[] = $this->_fieldPrefix . 'name = ' . $this->doQuote($name);
        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 1';
        $data = $this->query($sql);
        $item = $this->parseEntity($data[0]);
        return $item;
    }
}
