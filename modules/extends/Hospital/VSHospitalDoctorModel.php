<?php
/**
 * Class VSHospitalDoctorModel
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

// require_once VS_EXTEND_PATH.'Profile'.DS.'VSProfileModel'.PHP_EXT;

class VSHospitalDoctorModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'doctors';
    protected $_primaryKey = 'doctors_id';
    protected $_fieldPrefix = 'doctors_';

    protected $_useCategory = true;

    public $modelProfile = null;

    public function getItem($doctorId = 0, $reload = false)
    {
        $doctor = parent::getItem($doctorId, $reload);
        $profile = $this->modelProfile->getItem($doctor->getProfileId());
        $doctor->setProfile($profile);

        return $doctor;
    }

    public function getByProfile(VSProfileEntity $profile) {
        $data = $this->first([], [
            $this->_fieldPrefix.'profile_id' => $profile->getId()
        ]);

        $doctor = $this->parseEntity($data);
        $doctor->setProfile($profile);

        return $doctor;
    }

    public function edit($doctorId = 0, $data = []) {
        $doctor = $this->getItem($doctorId);

        $profile = $this->modelProfile->edit($doctor->getProfileId(), $data, ['add_file' => false]);
        $doctor = $this->getByProfile($profile);

        parent::edit($doctor->getId(), $data);

        return $doctor;
    }

    public function add($data = [])
    {
        $profileId = $this->modelProfile->add($data, ['add_file' => false]);

        $data['profile_id'] = $profileId;
        $doctorId = parent::add($data);

        return $this->getItem($doctorId);
    }

    public function getAll($filters = []) {
        $sql = 'SELECT * FROM '.$this->_tableName;
        $isSearch = false;

        /**
         * For sorting
         */
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            // $orderSetting = 'created_at';
            // if (!empty(VSRequest::vs(0))) {
            //     $orderSetting = VSSetting::s(VSRequest::vs(0) . '_order_by', 'published_at');
            // }

            $order = ' ORDER BY '.$this->_fieldPrefix.'order DESC, '.$this->_primaryKey.' DESC';
            if (isset($filters['sort'])) {
                $filters['sort'] = VSArray::removeNull($filters['sort']);
            }

            if (!empty($filters['sort'])) {
                $order = ' ORDER BY ' . $this->_buildSortQuery($filters['sort']);
            }
        }

        $sql .= $order;
        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $doctors = $this->parseEntities($data);
        $profileIds = [];
        foreach($doctors as $doctorId => $doctor) {
            $profileIds[$doctor->getProfileId()] = $doctorId;
        }

        $profiles = $this->modelProfile->getByIds(VSArray::keys($profileIds));
        foreach($profiles as $profile) {
            $doctors[$profileIds[$profile->getId()]]->setProfile($profile);
        }

        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $categories = $modelCategory->getByModule('Hospital');
        $modelCategoryObject->mapItems($doctors, $categories);

        return $doctors;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity      = VSEntity::getInstance()->load($this);
        $this->modelProfile = VSModel::load('Profile');
    }
}
