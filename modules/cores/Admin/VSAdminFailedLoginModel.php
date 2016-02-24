<?php
/**
 * Class VSAdminFailedLoginModel
 */

class VSAdminFailedLoginModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'admin_failed_logins';
    protected $_primaryKey     = 'admin_failed_logins_id';
    protected $_fieldPrefix    = 'admin_failed_logins_';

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
    }
}
