<?php
/**
 * Class VSProfileModelTrait
 * @category Profile
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

trait VSProfileModelTrait
{
    private static $__instance = null;

    protected $_tableAdmin = TABLE_PREFIX . 'admin_profile';
    protected $_prefixAdmin = 'admin_profile_';

    public $modelLanguage = null;
    public $modelLink = null;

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
    
    public function getItem($itemId = 0, $reload = false)
    {
        $profile = parent::getItem($itemId, $reload);

        // Load links
        $this->modelLink->loadByProfile($profile);

        $profile->addLanguages($this->modelLanguage->getByProfileId($profile->getId()));

        return $profile;
    }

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

        $this->modelLanguage = VSModel::load($this, 'Language');
        $this->modelLink = VSModel::load($this, 'Link');
    }
}
