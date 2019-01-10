<?php
/**
 * Class VSHospitalPatientModel
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1.1
 */

class VSHospitalPatientModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'hospital_patients';
    protected $_primaryKey     = 'hospital_patients_id';
    protected $_fieldPrefix    = 'hospital_patients_';

    protected $_tableUser  = TABLE_PREFIX . 'users';
    protected $_prefixUser = 'users_';

    //protected $_multipleCategory = true;

    public $modelUser = null;

    public function getItem($patientId = 0, $reload = false) {
        $patient = parent::getItem($patientId, $reload);
        $patient->setUser(
            $this->modelUser->getItem($patient->getUserId())
        );

        return $patient;
    }

    public function getByIds($ids = [], $pageSize = 0)
    {
        $ids = VSArray::removeNull($ids);
        if (empty($ids)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_primaryKey . ' IN (' . implode(',', $ids) . ')';

        if (empty($pageSize)) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $pageSize, true);
        }

        $userIds  = [];
        $patients = [];
        foreach ($data as $row) {
            $patient                     = $this->parseEntity($row);
            $patients[$patient->getId()] = $patient;
            $userIds[$patient->getId()] = $patient->getUserId();
        }

        if (!empty($userIds)) {
            $users = $this->modelUser->getByIds($userIds);
            foreach ($userIds as $patientId => $userId) {
                $patients[$patientId]->setUser($users[$userId]);
            }
        }

        return $patients;
    }

    public function getByUser(VSUserEntity $user)
    {
        $data = $this->first([], [
            $this->_fieldPrefix . 'user_id' => $user->getId(),
        ]);

        if (empty($data)) {
            return null;
        }

        $patient = $this->parseEntity($data);
        $patient->setUser($user);
        
        return $patient;
    }

    public function getByCode($code = '')
    {
        $data = $this->first([], [
            $this->_fieldPrefix . 'code' => $code,
        ]);

        if (empty($data)) {
            return null;
        }

        return $this->parseEntity($data);
    }

    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $sql = 'SELECT p.*, u.* FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableUser . ' u
                ON u.' . $this->_prefixUser . 'id = p.' . $this->_fieldPrefix . 'user_id';

        $condition = 'p.' . $this->_fieldPrefix . 'code = LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
         OR u.' . $this->_prefixUser . 'first_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
         OR u.' . $this->_prefixUser . 'last_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
         OR u.' . $this->_prefixUser . 'email LIKE(' . $this->doQuote('%' . $keyword . '%') . ')';

        if (!empty($ignoreIds)) {
            $condition = '(' . $condition . ') AND u.' . $this->_fieldPrefix . 'id NOT IN(' . $ignoreIds . ')';
        }

        $data = $this->query($sql);

        $patients = [];
        foreach ($data as $row) {
            $patient = $this->parseEntity($row);
            $user    = $this->modelUser->parseEntity($row);
            $patient->setUser($user);

            $patients[$user->getId()] = $patient;
        }

        return $patients;
    }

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
        $this->_entity   = VSEntity::getInstance()->load($this);
        $this->modelUser = VSModel::load('User');
    }

    // public function getAll($active = false)
    // {
    //     $elements = array();
    //     $where    = array($this->_fieldPrefix . '' => );
    //     if ($active) {
    //         $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
    //     }
    //     $elements['where'] = $where;
    //     $elements['pagesize'] = ;
    //
    //     $data     = $this->getPagingData($elements);
    //     $items = array();
    //     foreach ($data as $k => $v) {
    //         $item                     = clone $this->_entity->init($v);
    //         $items[$item->getId()] = $item;
    //     }
    //
    //     $this->_items = array_merge($items, $this->_items);
    //
    //     return $items;
    // }
}
