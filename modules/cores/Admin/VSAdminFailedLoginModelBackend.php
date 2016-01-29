<?php
/**
 * Class VSAdminFailedLoginModelBackend
 */

class VSAdminFailedLoginModelBackend extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'admin_failed_logins';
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
