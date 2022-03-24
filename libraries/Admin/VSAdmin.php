<?php
/**
 * Class VSAdmin
 * @category Library
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.2
 * @since VCMS 7.0, Admin 1.0
 */
class VSAdmin extends VSModelBackend
{
    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . 'admin';
    protected $_primaryKey  = 'admin_id';
    protected $_fieldPrefix = 'admin_';

    protected $_tableGroup  = TABLE_PREFIX . 'groups';
    protected $_prefixGroup = 'groups_';

    protected $_prefixAdminGroup = 'admin_groups_';
    protected $_tableAdminGroup  = TABLE_PREFIX . 'admin_groups';

    protected $_prefixPermission = 'permissions_';
    protected $_tablePermission  = TABLE_PREFIX . 'permissions';

    protected $_prefixGroupPermission = 'groups_permissions_';
    protected $_tableGroupPermission  = TABLE_PREFIX . 'groups_permissions';

    protected $_tableAdminRole  = TABLE_PREFIX . 'admin_roles';
    protected $_prefixAdminRole = 'admin_roles_';

    protected $_tableGroupRole  = TABLE_PREFIX . 'groups_roles';
    protected $_prefixGroupRole = 'groups_roles_';

    /**
     * Authenticated admin
     * @var VSAdminEntity or null
     */
    private static $_authenticated = null;

    /**
     * Clear all cookie and session related to login.
     * This still testing function.
     * @return boolean
     */
    public static function clearSession()
    {
        VSSession::forget('admin_id');
        VSSession::forget('admin_login_token');

        VSCookie::destroy('admin_login_remember');
        VSCookie::destroy('admin_id');
        VSCookie::destroy('admin_login_token');
        // VSCookie::destroyAll();
        
        self::$_authenticated = null;

        return true;
    }

    public function routeGroup()
    {
        // No need to do anything if admin is not authenticated
        if (null === $this->_authenticated) {
            return;
        }

        $sql = 'SELECT g.* FROM ' . $this->_tableAdminGroup . ' ag
            LEFT JOIN ' . $this->_tableGroup . ' g
                ON g.' . $this->_prefixGroup . 'id = ag.' . $this->_prefixAdminGroup . 'group_id
            WHERE ag.' . $this->_prefixAdminGroup . 'admin_id = ' . $this->_authenticated->getId() . '
            AND g.' . $this->_prefixGroup . 'default_route IS NOT NULL
            ORDER BY ag.' . $this->_prefixAdminGroup . 'id DESC LIMIT 0,1';
        $data = $this->query($sql);

        if (!empty($data)) {
            $modelGroup = VSModel::load('Permission', 'Group');
            $group      = $modelGroup->parseEntity(VSArray::first($data));
            VSRedirect::to($group->getDefaultRoute());
        }

        VSEvent::trigger('admin/route/group', $this->_authenticated);
    }

    public static function getPublicBarHTML()
    {
        $admin = self::getInstance();

        if (null === $admin->_authenticated
            || !empty(VSSetting::s('admin_public_bar_disable', 0))
            || VSGoogleAmp::isValid()) {
            return '';
        }

        return '<script>
        var $baseURL = \'' . BASE_URL . '\';
        var $path = \'' . VSRequest::get('vs') . '\';
        var $langCode = \'' . VSLanguagePublic::getInstance()->getLanguage()->getCode() . '\';
        $(document).ready(function(){
            $vs.AdminPanel();
        });
        </script>';
    }

    /**
     * Loading permission data for current logged in admin.
     */
    private function __loadPermissions()
    {
        // Make sure this method just work if permission module is installed
        if (!VSModule::checkInstall('Permission')) {
            return;
        }

        $admin   = $this->_authenticated;
        $adminId = $admin->getId();
        // Type when permission just loaded
        $defaultType = false;
        // Type when permission is assigned
        $setType = true;
        // First getting all defined permissions
        $permissions = VSAdminPermission::getInstance()->getAll(true);
        foreach ($permissions as $permission) {
            $admin->setPermission($permission->getPath(), $defaultType);
        }

        // Loading permission assigned to group that this admin belong to
        $sql = 'SELECT p.' . $this->_prefixPermission . 'path AS path,
                p.' . $this->_prefixPermission . 'id AS id
            FROM ' . $this->_tableAdminGroup . ' ag
            LEFT JOIN ' . $this->_tableGroupPermission . ' gp
                ON ag.' . $this->_prefixAdminGroup . 'group_id = gp.' . $this->_prefixGroupPermission . 'group_id
            LEFT JOIN ' . $this->_tablePermission . ' p
                ON gp.' . $this->_prefixGroupPermission . 'permission_id = p.' . $this->_prefixPermission . 'id
            WHERE ag.' . $this->_prefixAdminGroup . 'admin_id = ' . $adminId . '
            AND p.' . $this->_prefixPermission . 'status = 1';
        $dataPermissionGroup = $this->query($sql);

        foreach ($dataPermissionGroup as $data) {
            $admin->setPermission($data['path'], $setType);
        }

        // Load permission assigned to role that this admin belong to
        $sql = 'SELECT p.' . $this->_prefixPermission . 'path AS path,
                p.' . $this->_prefixPermission . 'id AS id
            FROM ' . $this->_tableAdminRole . ' ar
            LEFT JOIN ' . $this->_tableGroupRole . ' gr
                ON gr.' . $this->_prefixGroupRole . 'role_id = ar.' . $this->_prefixAdminRole . 'role_id
            LEFT JOIN ' . $this->_tableGroupPermission . ' gp
                ON gp.' . $this->_prefixGroupPermission . 'group_id = gr.' . $this->_prefixGroupRole . 'group_id
            LEFT JOIN ' . $this->_tablePermission . ' p
                ON p.' . $this->_prefixPermission . 'id = gp.' . $this->_prefixGroupPermission . 'permission_id
            WHERE ar.' . $this->_prefixAdminRole . 'admin_id = ' . $adminId . '
            AND p.' . $this->_prefixPermission . 'status=1';

        $datePermissionRole = $this->query($sql);
        foreach ($datePermissionRole as $data) {
            $admin->setPermission($data['path'], $setType);
        }

        VSEvent::trigger('admin/permission/load', $admin);
    }

    /**
     * Load current authenticated login admin data.
     * Loaded admin will be stored in $this->_authenticated.
     * @param $adminId
     * @return void
     */
    private function __loadAdmin($adminId):void
    {
        $this->_authenticated = $this->getItem($adminId);
        // Only run if version is compatible
        VSModule::blockVersion('Profile',VSVersion::create('1.1'), function() {
            $modelProfile = VSModel::load('Profile');
            $profile = $modelProfile->loadByAdmin($this->_authenticated);
            if(null !== $profile) VSFileHandler::requestFeatured('Profile', [ $profile->getId() ]);
        });

        // If permission module is installed, load it for this logged in admin
        $this->__loadPermissions();
    }

    /**
     * Authenticate if admin login session is valid.
     * @return boolean - result true or false.
     */
    public function authenticate():bool
    {
        // Check if remember have been flagged
        // If not get admin login from session
        $remember = VSCookie::get('admin_login_remember');
        if (!empty($remember)) {
            $adminId = VSCookie::get('admin_id');
            $token   = VSCookie::get('admin_login_token');
        } else {
            $adminId = VSSession::get('admin_id');
            $token   = VSSession::get('admin_login_token');
        }
        // ddd($remember, $adminId, $token);
        // Validate login token
        $result = VSAdminLogin::getInstance()->validate($adminId, $token);
        
        if (false === $result) {
            $this->clearSession();
            return false;
        }

        try {
            // ddd('Loading admin...');
            $this->__loadAdmin($adminId);
        } catch (VSException $e) {ddd($e->message());
            $this->clearSession();
            return false;
        }

        return true;
    }

    public function getAuthenticatedAdmin()
    {
        VSException::deprecated(__METHOD__, 'VSAdmin::getAuthenticated()');
    }

    public static function getAuthenticated()
    {
        return self::getInstance()->_authenticated;
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        // if(empty(VSRequest::get('vs'))) ddd('here');
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
