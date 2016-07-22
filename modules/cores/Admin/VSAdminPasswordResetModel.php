<?php
/**
 * Class VSAdminPasswordResetModel
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSAdminPasswordResetModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'admin_password_resets';
    protected $_primaryKey     = 'admin_password_resets_id';
    protected $_fieldPrefix    = 'admin_password_resets_';
    private $__data            = array();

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

    public function insertPasswordReset($email, $token)
    {
        $data = array(
            $this->_fieldPrefix . 'email' => $email,
            $this->_fieldPrefix . 'token' => $token,
        );
        return $this->add($data);
    }

    public function existPasswordReset($email, $token)
    {
        $where  = $this->_fieldPrefix . "email='" . $email . "' AND " . $this->_fieldPrefix . "token='" . $token . "'";
        $result = $this->count($where);
        if ($result < 1) {
            return false;
        }

        return true;
    }

    public function removePasswordReset($email)
    {
        $where  = array($this->_fieldPrefix . "email" => $email);
        $result = $this->massDelete($where);

        return $result;
    }
}
