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

class VSBusinessServiceModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'business_services';
    protected $_primaryKey  = 'business_services_id';
    protected $_fieldPrefix = 'business_services_';

    protected $_tableObject  = TABLE_PREFIX . 'businesses_objects';
    protected $_prefixObject = 'businesses_objects_';
    protected $_tableGroup  = TABLE_PREFIX . 'business_service_groups';
    protected $_prefixGroup = 'business_service_groups_';
    //protected $_businessId   = 'business_id';
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    
    /**
     * Overwrite method of VSModelBackend::add().
     * @param  array $data
     */
    public function add($data = [], $option = '')
    {
        $language     = VSLanguageBackend::getInstance()->getContentLanguage();
        $data['lang'] = $language->getCode();
        $serviceId   = parent::add($data);

        return $serviceId;
    }

    

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;
        if (!empty($filters['lang'])) {
            $lang = $filters['lang'];
        }
        else{
            $lang = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        }
        $conditions   = [];
        $conditions[] = $this->_fieldPrefix . 'lang = ' . $this->doQuote($lang);
        if (!empty($filters['status'])) {
            $conditions[]=$this->_fieldPrefix . 'status = ' . $filters['status'];
        }
        if (isset($filters['search']) && !empty($filters['search'])) {
            $conditions[] = $this->_fieldPrefix . 'name like "%' . $filters['search'] .'%"';
            $isSearch = true;
        }

        if (!empty($filters['ignore_ids'])) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }
        if (!empty($filters['services'])) {
            $conditions[] = $this->_fieldPrefix . 'group_id IN(' . $filters['services'] . ')';
        }
        if (!empty($filters['supplier_id'])) {
            $conditions[] = $this->_fieldPrefix .'supplier_id = ' . intval($filters['supplier_id']);
        }
        
        $limit = VSSetting::s('business_admin_service_pagesize', 20);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = true;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        // Sorting
        // Default sort
        $order = ' ORDER BY ' . $this->_fieldPrefix . 'name ASC, ' . $this->_primaryKey . ' DESC';
        if ($isSearch === false) {
            // Default sorting
            $order = ' ORDER BY ' . $this->_fieldPrefix . 'name ASC, ' . $this->_primaryKey . ' DESC';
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
        if ($paging == true) {
            $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
        }
        else{
            $data = $this->query($sql);
        }
        $businesses = $this->parseEntities($data);
        $services = [];
        $model = VSModel::load('Business');
        $modelGroup = VSModel::load($model,'ServiceGroup');
        foreach ($businesses as $value) {
            $group = $modelGroup->getItem($value->getGroupId());
            $value->setGroup($group);
            $services[] = $value;
        }
        return $services;
    }
    public function loadByBusiness(VSBusinessEntity $business)
    {
        if ($business == null) {
            throw new VSExeption(__METHOD__ . ' - Object is empty');
        }
        $sql = 'SELECT s.* FROM ' . $this->_tableName . ' s
            LEFT JOIN ' . $this->_tableObject . ' o
            ON s.' . $this->_primaryKey . ' = o.' . $this->_prefixObject . 'object_id' . '
            WHERE o.' . $this->_prefixObject . 'object_type = ' . $this->doQuote('Service') . '
            AND o.' . $this->_prefixObject . 'business_id = ' . $business->getId() . '
            AND s.' . $this->_fieldPrefix . 'status = 1 
            ORDER BY s.' . $this->_fieldPrefix . 'name DESC, s.' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql);

        $services = $this->parseEntities($data);
        $business->setServices($services);

        return $services;
    }
    public function getByGroupType($type = 1)
    {
        $sql = 'select s.* from ' . $this->_tableName . ' s inner join ' . $this->_tableGroup . ' g on s.' . 
                $this->_fieldPrefix . 'group_id = g.' . $this->_prefixGroup . 'id where g.' . $this->_prefixGroup . 'type = ' . $type . ' order by s.' . $this->_fieldPrefix . 'name asc';
        $limit = VSSetting::s('business_service_public_pagesize', 10);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }
        $paging = true;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $services = $this->parseEntities($data);
        $model = VSModel::load('Business');
        $modelGroup = VSModel::load($model,'ServiceGroup');
        foreach ($services as $key => $value) {
            $group = $modelGroup->getItem($value->getGroupId());
            $services[$key]->setGroup($group);
        }
        return $services;
    }
    public function getByGroup(VSEntity $group)
    {
        //$condition = [$this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode()];
        $condition = [$this->_fieldPrefix . 'status' => 1];
        $condition +=[$this->_fieldPrefix . 'group_id' => $group->getId()];
        $list = $this->get([], $condition,
            'ORDER BY ' . $this->_fieldPrefix . 'name ASC,' . $this->_primaryKey . ' DESC');
        $services = $this->parseEntities($list);
        $model = VSModel::load('Business');
        foreach ($services as $key => $value) {
            $business = $model->getItem($value->getSupplierId());
            $services[$key]->setBusiness($business);
        }
        $group->addServices($services);
        return $services;
    }
    public function inGroup(VSBusinessServiceGroupEntity $group ,$services = null)
    {
        foreach ($services as $key => $value) {
            if ($value->getGroupId() == $group->getId()) {
                $group->addService($value);
            }
        }
    }
    
}
