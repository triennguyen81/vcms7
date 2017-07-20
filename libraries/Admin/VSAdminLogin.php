<?php
/**
 * Class VSAdminLogin
 * @category Library
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

    public function validate($adminId = 0, $token = "")
    {
        if (is_null($adminId) || empty($token)) {
            return false;
        }

        $adminId = intval($adminId);

        $loginData = $this->get(array(), array($this->_fieldPrefix . 'admin_id' => $adminId),
        "ORDER BY ".$this->_primaryKey." DESC");

        if (empty($loginData)) {
            return false;
        }

        $login = $this->parseEntity(current($loginData));

        if (!VSPassword::verify($token, $login->getToken())) {
            $this->removeLogin($adminId);
            return false;
        }

        return true;
    }

    public function removeLogin($adminId = 0)
    {
        if (is_null($adminId)) {
            return;
        }

        $this->massDelete(array($this->_fieldPrefix . 'admin_id' => intval($adminId)));
    }
}
