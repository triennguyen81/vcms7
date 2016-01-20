<?php
/**
 * Class VSAdminEntity
 */

class VSAdminEntity extends VSEntity
{
    private static $__instance = null;
    private $__lang;
    private $__email;
    protected $_status;
    protected $_password;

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
        if (VS_ADMIN) {
            $this->__lang = VSLanguageBackend::getInstance();
        } else {
            $this->__lang = VSLanguagePublic::getInstance();
        }
    }

    public function setStatus($status = false)
    {
        if ($status) {
            $status = true;
        } else {
            $status = false;
        }

        $this->_status = $status;
    }

    public function getPassword()
    {
        return $this->_password;
    }

    public function setPassword($value)
    {
        $this->_password = VSPassword::passwordHash($this->_password);
    }
}
