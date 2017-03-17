<?php
/**
 * Class VSAdmin
 * @category Library
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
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
        // First getting all defined