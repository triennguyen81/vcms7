<?php
/**
 * Class VSAdmin
 * @category Library
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 * @since 7.0
 */
class VSAdmin extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'admin';
    protected $_primaryKey  = 'admin_id';
    protected $_fieldPrefix = 'admin_';

    protected $_agPrefix = "admin_groups_";
    protected $_agTable  = TABLE_PREFIX . "admin_groups";

    protected $_pPrefix = "permissions_";
    protected $_pTable  = TABLE_PREFIX . "permissions";

    protected $_gpPrefix = "groups_permissions_";
    protected $_gpTable  = TABLE_PREFIX . "groups_permissions";

    protected $_gPrefix = "groups_";
    protected $_gTable = TABLE_PREFIX . "groups";

    private static $__instance   = null;

    /**
     * Authenticated admin
     * @var VSAdminEntity or null
     */
    private $_authenticatedAdmin = null;
    private $_login;

    /**
     * Loading permission data for current logged in admin.
     */
    private function __loadPermissions()
    {
        // Make sure this method just work if permission module is installed
        if (!VSModule::checkInstall('Permission')) {
            return;
        }

        $admin   = $this->_authenticatedAdmin;
        $adminId = $admin->getId();
        // Type when permission just loaded
        $defaultType = false;
        // Type when permission is assigned
        $setType = true;
        // First getting all defined permissions
        $permissions = VSPermission::getInstance()->getAll(true);
        foreach ($permissions as $permission) {
            $admin->setPermission($permission->getPath(), $defaultType);
        }
        // Loading permission assigned to group that this admin belong to
        $sql = "SELECT p." . $this->_pPrefix . "path AS path, p." . $this->_pPrefix . "id AS id FROM " . $this->_agTable . " ag " .
        "LEFT JOIN " . $this->_gpTable . " gp ON ag." . $this->_agPrefix . "groups_id=gp." . $this->_gpPrefix . "groups_id " .
        "LEFT JOIN " . $this->_pTable . " p ON gp." . $this->_gpPrefix . "permissions_id=p." . $this->_pPrefix . "id " .
        "WHERE ag." . $this->_agPrefix . "admin_id=" . $adminId . " AND p." . $this->_pPrefix . 'status=1';
        $pData1 = $this->query($sql);
        foreach ($pData1 as $data) {
            $admin->setPermission($data['path'], $setType);
        }
        // Load permission assigned to role that this admin belong to
        $arPrefix = "admin_roles_";
        $grPrefix = "groups_roles_";
        $sql      = "SELECT p." . $this->_pPrefix . "path AS path,p." . $this->_pPrefix . "id AS id FROM " . TABLE_PREFIX . "admin_roles ar " .
        "LEFT JOIN " . TABLE_PREFIX . "groups_roles gr ON gr." . $grPrefix . "roles_id=ar." . $arPrefix . "roles_id " .
        "LEFT JOIN " . $this->_gpTable . " gp ON gp." . $this->_gpPrefix . "groups_id=gr." . $grPrefix . "groups_id " .
        "LEFT JOIN " . $this->_pTable . " p ON p." . $this->_pPrefix . "id=gp." . $this->_gpPrefix . "permissions_id " .
        "WHERE ar." . $arPrefix . "admin_id=" . $adminId . " AND p." . $this->_pPrefix . 'status=1';
        $pData2 = $this->query($sql);
        foreach ($pData2 as $data) {
            $admin->setPermission($data['path'], $setType);
        }
    }

    /**
     * Load current authenticated login admin data.
     * Loaded admin will be stored in $this->_authenticatedAdmin.
     */
    private function __loadAdmin()
    {
        $adminId = intval(VSSession::get('admin_id'));

        if ($adminId < 0) {
            $adminData = array(
                'admin_id'         => $adminId,
                'admin_email'      => VSSession::get('admin_email'),
                'admin_first_name' => VSSession::get('admin_first_name'),
                'admin_last_name' => VSSession::get('admin_last_name'),
                'admin_avatar' => VSSession::get('admin_avatar')
            );
            $this->_authenticatedAdmin = $this->parseEntity($adminData);
            return;
        }

        $this->_authenticatedAdmin = $this->getItem($adminId);
        // If permission module is installed, load it for this logged in admin
        $this->__loadPermissions();
    }

    /**
     * Authenticate if admin login session is valid.
     * @return boolean - result true or false.
     */
    public function authenticate()
    {
        $adminId = VSSession::get('admin_id');
        $token   = VSSession::get('admin_login_token');

        $result = $this->_login->validate($adminId, $token);
        if ($result === false) {
            return false;
        }

        $this->__loadAdmin();
        return true;
    }

    public function getAuthenticatedAdmin()
    {
        return $this->_authenticatedAdmin;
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
        // Only load login if this is exactly VSAdmin
        if (get_class($this) == 'VSAdmin') {
            $this->_login = VSModel::getInstance()->load($this, 'Login');
        }

    }
}
