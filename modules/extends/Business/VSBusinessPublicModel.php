<?php
/**
 * Class VSBusinessPublicModel
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2, Business 7.0
 */

class VSBusinessPublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'businesses';
    protected $_primaryKey  = 'businesses_id';
    protected $_fieldPrefix = 'businesses_';

    protected $_tableService   = TABLE_PREFIX . 'business_services';
    protected $_fieldServicePrefix = 'business_services_';

    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_tableObject  = TABLE_PREFIX . 'businesses_objects';
    protected $_prefixObject = 'businesses_objects_';

    protected $_tableAttributeObject  = TABLE_PREFIX . 'attributes_objects';
    protected $_prefixAttributeObject = 'attributes_objects_';

    protected $_useCategory = true;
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
            ON b.' . $this->_primaryKey . ' = o.' . $this->_prefixObject . 'business_id
            WHERE o.' . $this->_prefixObject . 'object_type = ' . $this->doQuote($moduleName) . '
            AND o.' . $this->_prefixObject . 'object_id = ' . $objectId . '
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
    public function getItem($id = 0, $reload = false)
    {
        $business = parent::getItem($id);
        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s('business_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $modelLocation->loadByObject($business);
        }
        $serviceModel = VSModel::load($this,'Service',true);
        $serviceModel->loadByBusiness($business);
        return $business;

    }
    public function getAll($filters = [])
    {
        $sql          = 'SELECT b.* FROM ' . $this->_tableName . ' b ';
        $conditions   = [];
        $conditions[] = 'b.' . $this->_fieldPrefix . 'status = 1
            AND ' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode());

        // Sku & title search
        $isSearch = false;
        if (!empty($filters['name'])) {
            $conditions[] = 'MATCH(b.' . $this->_fieldPrefix . 'name) AGAINST(' .
            $this->doQuote($filters['name']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;

            unset($filters['name']);
        }

        if (!empty($filters['short_name'])) {
            $conditions[] = 'MATCH(b.' . $this->_fieldPrefix . 'short_name) AGAINST(' .
            $this->doQuote($filters['short_name']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;

            unset($filters['short_name']);
        }

        if (!empty($filters['phone'])) {
            $conditions[] = 'MATCH(b.' . $this->_fieldPrefix . 'phone) AGAINST(' .
            $this->doQuote($filters['phone']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;

            unset($filters['phone']);
        }

        if (!empty($filters['email'])) {
            $conditions[] = 'b.' . $this->_fieldPrefix . 'email LIKE ' .
            $this->doQuote("%{$filters['email']}%");
            $isSearch = true;

            unset($filters['email']);
        }

        if (!empty($filters['address'])) {
            $conditions[] = 'MATCH(b.' . $this->_fieldPrefix . 'address) AGAINST(' .
            $this->doQuote($filters['address']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;

            unset($filters['address']);
        }

        if (!empty($filters['areas'])) {
            $areas         = VSArray::removeNull($filters['areas']);
            $modelLocation = VSModel::load('Location');
            $locationQuery = $modelLocation->getObjectIdsByAreaIdQuery('Business', VSArray::last($areas), $this->_primaryKey);
            $conditions[]  = 'b.' . $this->_primaryKey . ' IN (' . $locationQuery . ')';
            unset($filters['areas']);
        }

        // Add category filters
        if (!empty($filters['categories'])) {
            $categoryIds = VSArray::removeEmpty($filters['categories']);
            if (!empty($categoryIds)) {
                $sql .= 'LEFT JOIN ' . $this->_tableCategory . ' co ' .
                'ON co.' . $this->_prefixCategory . 'object_id = b.' . $this->_primaryKey . ' ';
                $conditions[] = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt( $categoryIds)) . ')
                    AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Business');
            }

            unset($filters['categories']);
        }

        // Assign sort
        $sort = [];
        if (!empty($filters['sort'])) {
            $sort = $filters['sort'];
            unset($filters['sort']);
        }

        // Assign limit
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        } else {
            $limit = VSSetting::s('business_public_limit', 12);
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
            unset($filters['paging']);
        }

        // Attribute filters
        $subSql       = [];
        $subSqlString = '';
        if (!empty($filters)) {
            $modelAttribute = VSModel::load('Attribute');
            $subSqlString   = 'SELECT ao1.' . $this->_prefixAttributeObject . 'object_id AS ' . $this->_primaryKey . ' FROM ';
            $count          = 1;
            foreach ($filters as $attr => $filter) {
                // Remove null values
                $filter = VSArray::removeNull($filter);
                // If filter value is null, ignore filter
                if (empty($filter)) {
                    continue;
                }
                // Declare negative statement
                $not = '';
                if (VSString::has($attr, 'not_')) {
                    $not  = 'NOT ';
                    $attr = VSString::removeFirst($attr, '_');
                }

                // Get attribute id
                $attributeId = VSString::removeFirst($attr, '_');
                if (!is_int($attributeId)) {
                    // Using key
                    if ($attribute = $modelAttribute->getByKey($attr)) {
                        $attributeId = $attribute->getId();
                    }
                }

                // Attribute does not exists, ignore filter
                if (empty($attribute)) {
                    continue;
                }

                $subSql[$count] = '(SELECT ' . $this->_prefixAttributeObject . 'object_id FROM ' . $this->_tableAttributeObject .
                ' WHERE ' . $this->_prefixAttributeObject . 'attribute_id = ' . intval($attributeId);

                if (VSArray::valid($filter) || VSArray::has($attribute->getType(), VSAttributeType::HAS_ITEM)) {
                    $subSql[$count] .= ' AND ' . $this->_prefixAttributeObject . 'value ' . $not . 'IN (' . VSString::implode(', ', $filter, '\'%s\'') . ')';
                } else {
                    $subSql[$count] .= ' AND ' . $this->_prefixAttributeObject . 'value ' . $not . 'LIKE ' . $this->doQuote("%{$filter}%");
                }

                $subSql[$count] .= ' AND ' . $this->_prefixAttributeObject . 'object_type = ' . $this->doQuote('Business') . ') ao' . $count;

                if ($count > 1) {
                    $subSql[$count] .= ' ON ao1.' . $this->_prefixAttributeObject . 'object_id = ao' . $count . '.' . $this->_prefixAttributeObject . 'object_id';
                }

                $count++;
            }
        }

        if (!empty($subSql)) {
            $subSqlString .= VSString::implode(' INNER JOIN ', $subSql);
            $conditions[] = 'b.' . $this->_primaryKey . ' IN (' . $subSqlString . ')';
        }

        // Ordering
        if ($isSearch === false) {
            if (empty($sort)) {
                $order = ' ORDER BY b.' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
            } else {
                $order = ' ' . $this->_buildSortQuery($sort);
            }
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) . $order;
        //ddd($sql);
        $data       = $this->getPagingByCustomSQL($sql, $limit, $paging);
        $businesses = $this->parseEntities($data);

        return $businesses;
    }
    public function loadByService(VSEntity $service)
    {
        $sql = 'select b.*  from ' . $this->_tableName . ' b inner join ' . $this->_tableObject . ' o on b.' .
                $this->_primaryKey . ' = o.' . $this->_prefixObject .'business_id where o.' . $this->_prefixObject . 'object_id = ' . $service->getId() .
                ' and o.' . $this->_prefixObject . 'object_type = ' . $this->doQuote('Service'). " order by b." .$this->_fieldPrefix . 'name asc';
        $data = $this->query($sql);
        $business = $this->parseEntities($data);
        $service->setBusiness($business);
        return;
    }
    public function searchService($filters = [])
    {   
        $conditions =[];
        $sql = 'select b.' . $this->_primaryKey . ' as b_id, b.'. $this->_fieldPrefix . 'name as b_name, s.' . $this->_fieldServicePrefix . 'id as s_id, s.' . $this->_fieldServicePrefix . 'name as s_name, ' .
         $this->_fieldServicePrefix . 'year as year, ' . $this->_fieldServicePrefix . 'market as market, ' . $this->_fieldServicePrefix . 'description as description, ' . $this->_fieldServicePrefix . 'customer as customer
         ,s.' . $this->_fieldServicePrefix . 'type as type from ' . $this->_tableName .' b inner join ' . $this->_tableObject . ' o on b.' . $this->_primaryKey . ' = o.' . $this->_prefixObject .'business_id 
         inner join ' . $this->_tableService .' s on o.' . $this->_prefixObject . 'object_id = s.' . $this->_fieldServicePrefix . 'id';
         if (isset($filters['name']) && !empty($filters['name'])) {
            $conditions[] = 'MATCH(' . $this->_fieldServicePrefix . 'name) ' .
            'AGAINST(' . $this->doQuote($filters['name']) . ' IN NATURAL LANGUAGE MODE)';
            
        }
        else{
            if (!empty($filters['services'])) {
                $conditions[] = 's.' . $this->_fieldServicePrefix . 'id in('. $filters['services'].')';
            }
        }
        
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }
        $order = ' order by b_name asc';
        $sql .= $order;
        $data = $this->getPagingByCustomSQL($sql, 15, true);
        return $data;
    }
}
