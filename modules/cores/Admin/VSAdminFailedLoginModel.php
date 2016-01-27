<?php
/**
 * Class VSAdminFailedLoginModel
 */

class VSAdminFailedLoginModel extends VSModel
{
    private static $__instance = null;
    protected $_table          = TABLE_PREFIX . 'vcms_admin_failed_logins';
    protected $_primaryKey     = 'admin_failed_logins_id';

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
    }
}
