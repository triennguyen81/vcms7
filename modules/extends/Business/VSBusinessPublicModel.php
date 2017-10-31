<?php
/**
 * Class VSBusinessPublicModel
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2, Business 7.0
 */

class VSBusinessPublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'businesses';
    protected $_primaryKey  = 'businesses_id';
    protected $_fieldPrefix = 'businesses_';

    protected $_tableObject = TABLE_PREFIX.'businesses_objects';
    protected $_prefixObject = 'businesses_objects_';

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
        $objectId = intval($objectId);
        if(is_string($object) && empty($objectId)) {
            throw new VSException(__METHOD__.' - Object id is empty');
        }
        else {
            $objectId = $object->getId();
        }

        $sql = 'SELECT b.* FROM ' . $this->_tableName . ' b
            LEFT JOIN ' . $this->_tableObject . ' o
            ON b.' . $this->_primaryKey . ' = o.' . $this->_prefixObject . 'business_id
            WHERE o.' . $this->_prefixObject . 'object_type = '.$this->doQuote($moduleName).'
            AND o.' . $this->_prefixObject . 'object_id = ' .$objectId.'
            ORDER BY b.' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql);

        $businesses = $this->parseEntities($data);

        $object->addBusinesses($businesses);

        return $businesses;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($filters = array())
    {
        $sql = 'SELECT * FROM '.$this->_tableName;
        $conditions = [];
        $conditions[] = $this->_fieldPrefix.'status = 1';

        if (!empty($filters['areas'])) {
            $areas         = VSArray::removeNull($filters['areas']);
            $modelLocation = VSModel::load('Location');
            $locationQuery = $modelLocation->getObjectIdsByAreaIdQuery('Business', VSArray::last($areas), $this->_primaryKey);
            $conditions[]   = $this->_primaryKey . ' IN (' . $locationQuery . ')';
            unset($filters['areas']);
        }

        // Assign limit
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        } else {
            $limit = VSSetting::s('business_public_limit', 12);
        }

        $sql .= ' WHERE '.VSString::implode(' AND ', $conditions).'
            ORDER BY '.$this->_fieldPrefix.'order DESC';

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $businesses = $this->parseEntities($data);

        return $businesses;
    }
}
