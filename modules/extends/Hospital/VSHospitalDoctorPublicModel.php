<?php

class VSHospitalDoctorPublicModel extends VSModelPublic {
    protected $_tableName   = TABLE_PREFIX . 'doctors';
    protected $_primaryKey = 'doctors_id';
    protected $_fieldPrefix = 'doctors_';

    protected $_tableCategory = TABLE_PREFIX.'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_useCategory = true;

    public $modelProfile = null;

    public function getByCategory(VSCategoryEntity $category, $filters = []) {
        $sql = 'SELECT d.* FROM ' . $this->_tableName . ' d
            LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = d.' . $this->_primaryKey . '
                AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('HospitalDoctor') . '
            WHERE co.' . $this->_prefixCategory . 'category_id = '.$category->getId().'
                AND ' . $this->_fieldPrefix . 'status > 0';

        $sql .= ' GROUP BY d.' . $this->_primaryKey;

        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY ' . $this->_primaryKey.' DESC';
        } else {
            $sql .= ' ORDER BY ' . $this->_buildSortQuery($filters['sort']);
        }

        if (empty($filters['limit'])) {
            $filters['limit'] = 12;
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $filters['limit'], $paging);
        $doctors = $this->parseEntities($data);

        $profileIds = [];
        foreach($doctors as $doctorId => $doctor) {
            $profileIds[$doctor->getProfileId()] = $doctorId;
        }

        $profiles = $this->modelProfile->getByIds(VSArray::keys($profileIds));
        foreach($profiles as $profile) {
            $doctors[$profileIds[$profile->getId()]]->setProfile($profile);
        }

        if (isset($filters['load_category']) && !empty($doctors)) {
            $modelCategory = VSModel::load('Category');
            $categories          = $modelCategory->getByModule('Hospital');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $modelCategoryObject->mapItems($doctors, $categories);
        }

        return $doctors;
    }

    public function getItem($doctorId = 0, $reload = false)
    {
        $doctor = parent::getItem($doctorId, $reload);
        $profile = $this->modelProfile->getItem($doctor->getProfileId());
        $doctor->setProfile($profile);

        return $doctor;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity      = VSEntity::getInstance()->load($this);
        $this->modelProfile = VSModel::load('Profile');
    }
}
