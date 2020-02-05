<?php
/**
 * Class VSAdminLogin
 * @category Library
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Admin 1.0
 */

class VSAdminLogin extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'admin_logins';
    protected $_fieldPrefix    = 'admin_logins_';
    protected $_primaryKey     = 'admin_logins_id';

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

    /**
     * Validate admin login.
     *
     * @param integer $adminId
     * @param string $token
     * @return boolean
     */
    public function validate($adminId = 0, $token = ''):bool
    {
        if (empty($adminId) || empty($token)) {
            return false;
        }

        $adminId = intval($adminId);

        $data = $this->get([], [ $this->_fieldPrefix . 'admin_id' => $adminId ],
            'ORDER BY ' . $this->_primaryKey . ' DESC');
        // No record for logged in data
        if (empty($data)) {
            return false;
        }

        $login = $this->parseEntity(VSArray::first($data));

        if (VSPassword::verify($token, $login->getToken())) return true;

        $this->removeLogin($adminId);
        return false;
    }

    /**
     * Remove all login session of specified admin id.
     *
     * @param integer $adminId
     * @return void
     */
    public function removeLogin($adminId = 0):void
    {
        if (null === $adminId) {
            return;
        }

        $this->massDelete([$this->_fieldPrefix . 'admin_id' => intval($adminId)]);
    }
}
