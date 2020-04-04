<?php
/**
 * Class ProfileModel
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Profile 1.0
 */

require_once 'Trait/VSModel.php';

class VSProfileModel extends VSModelBackend
{
    protected $_tableName = TABLE_PREFIX . 'profiles';
    protected $_primaryKey = 'profiles_id';
    protected $_fieldPrefix = 'profiles_';

    use VSProfileModelTrait;

    /**
     * Link a profile to admin.
     *
     * @param integer $adminId
     * @param integer $profileId
     * @return void
     */
    public function linkToAdmin(VSAdminEntity $admin = null, $profileId = 0) {
        if(null === $admin || empty($profileId)) return;

        $result = $this->insert([
            $this->_prefixAdmin . 'admin_id' => $admin->getId(),
            $this->_prefixAdmin . 'profile_id' => $profileId,
        ], $this->_tableAdmin);

        if (false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình tạo liên kết hồ sơ', 'profile_link_admin_error'
            );
        }

        $profile = $this->getItem($profileId);
        $admin->setProfile($profile);

        return $profile;
    }

    public function loadByAdmins($admins = [])
    {
        $sql = 'SELECT p.*, ap.' . $this->_prefixAdmin . 'admin_id as admin_id FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableAdmin . ' ap
                ON ap.' . $this->_prefixAdmin . 'profile_id = p.' . $this->_primaryKey . '
            WHERE ap.' . $this->_prefixAdmin . 'admin_id IN (' . VSString::implode(',', VSArray::parseInt(VSArray::keys($admins))) . ')';
        $data = $this->query($sql);

        if (empty($data)) {
            return [];
        }

        $profiles = [];
        foreach ($data as $row) {
            $profile = $this->parseEntity($row);
            $admins[$row['admin_id']]->setProfile($profile);
            $profiles[$profile->getId()] = $profile;
        }

        return $profiles;
    }

    /**
     * Add a profile by specified admin.
     *
     * @param VSAdminEntity $admin
     * @return VSProfileEntity
     */
    public function addByAdmin(VSAdminEntity $admin): VSProfileEntity
    {
        $profileId = $this->add([
            'first_name' => $admin->getFirstName(),
            'last_name' => $admin->getLastName(),
            'phone' => $admin->getPhone(),
            'email' => $admin->getEmail(),
            'address' => $admin->getAddress()
        ]);

        return $this->linkToAdmin($admin, $profileId);
    }

    /**
     * Load a profile that belong to an admin. 
     * If there is no profile linked to admin, auto create it if $autoCreate = TRUE.
     *
     * @param VSAdminEntity $admin
     * @param boolean $autoCreate
     * @return VSProfileEntity|null
     */
    public function loadByAdmin(VSAdminEntity $admin, $autoCreate = false): ?VSProfileEntity
    {
        $sql = 'SELECT p.* FROM ' . $this->_tableAdmin . ' pa
            LEFT JOIN ' . $this->_tableName . ' p
                ON p.' . $this->_primaryKey . ' = pa.' . $this->_prefixAdmin . 'profile_id
            WHERE pa.' . $this->_prefixAdmin . 'admin_id = ' . $admin->getId();
        $data = $this->query($sql);

        if (empty($data)) {
            if (false === $autoCreate) {
                return null;
            }

            $profile = $this->addByAdmin($admin);
        } else {
            $profile = $this->parseEntity(VSArray::first($data));
        }

        $admin->setProfile($profile);

        return $profile;
    }

    /**
     * Add links to a profile.
     *
     * @param VSProfileEntity $profile
     * @param array $data
     * @return void
     */
    public function addLinks(VSProfileEntity $profile, $data = []): void
    {
        $count = 0;
        foreach ($data as $dataLink) {
            if (empty($dataLink['url'])) {
                continue;
            }

            $dataLink['order'] = $count;
            $count++;
            $dataLink['profile_id'] = $profile->getId();
            if (empty($dataLink['id'])) {
                $this->modelLink->add($dataLink);
                continue;
            }

            $this->modelLink->edit($dataLink['id'], $dataLink);
        }
    }

    public function edit($profileId = 0, $data = [], $options = [])
    {
        $profile = parent::edit($profileId, $data);

        // Add links
        if (!empty($data['links'])) {
            $this->addLinks($profile, $data['links']);
        }

        $languages = $this->modelLanguage->getByProfileId($profile->getId());
        $languageIds = VSArray::keys($languages); //ddd($languages,$languageIds, $data['languages']);
        foreach ($data['languages'] as $languageId) {
            if (in_array($languageId, $languageIds)) {
                continue;
            }

            $dataLanguage = [
                'profile_id' => $profile->getId(),
                'language_id' => $languageId,
            ];

            $this->modelLanguage->add($dataLanguage);
        }

        foreach ($languageIds as $languageId) {
            if (in_array($languageId, $data['languages'])) {
                continue;
            }

            $this->modelLanguage->removeFromProfile($languageId, $profile);
        }

        return $profile;
    }

    public function add($data = [])
    {
        $profileId = parent::add($data);
        foreach ($data['languages'] as $languageId) {
            $dataLanguage = [
                'profile_id' => $profileId,
                'language_id' => $languageId,
            ];

            $this->modelLanguage->add($dataLanguage);
        }

        return $profileId;
    }

    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $condition = $this->_fieldPrefix . 'first_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
         OR ' . $this->_fieldPrefix . 'last_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
         OR ' . $this->_fieldPrefix . 'email LIKE(' . $this->doQuote('%' . $keyword . '%') . ')';

        if (!empty($ignoreIds)) {
            $condition = '(' . $condition . ') AND ' . $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . $condition . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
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
        $this->_entity = VSEntity::getInstance()->load($this);

        $this->modelLanguage = VSModel::load($this, 'Language');
        $this->modelLink = VSModel::load($this, 'Link');
    }

    public function getAll($filters = []): array
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions = [];
        if (!empty($filters['name'])) {
            $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'first_name, ' . $this->_fieldPrefix . 'last_name)
                 AGAINST(' . $this->doQuote($filters['name']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $limit = VSSetting::s('profile_public_limit', 12);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $paging, $limit);
        
        $profiles = $this->parseEntities($data);
        
        return $profiles;
    }
}
