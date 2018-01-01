<?php
/**
 * Class VSUserPasswordReset
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSUserPasswordResetModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'user_password_resets';
    protected $_primaryKey     = 'user_password_resets_id';
    protected $_fieldPrefix    = 'user_password_resets_';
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

    public function getByEmail($email = "") {
        // In hour, default 1 day
        $expiredLimit = VSSetting::s('user_reset_password_expired_limit',24);
        // First delete expired record
        $deleteSql = "DELETE FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."created_at < (NOW() - INTERVAL ? HOUR)";
        $this->query($deleteSql,array($expiredLimit));
        // Then get the last record matched email
        $data = $this->get(array(),array(
            $this->_fieldPrefix."email" => $email
        ),"ORDER BY ".$this->_primaryKey." DESC LIMIT 0,1");

        if(empty($data)) {
            throw new VSException(
                "Thông tin phục hồi mật khẩu với email mà bạn cung cấp không tồn tại hoặc đã hết hiệu lực",
                'user_reset_password_no_record'
            );
        }

        $reset = $this->parseEntity(current($data));

        return $reset;
    }

    public function removePasswordReset($email)
    {
        $where  = array($this->_fieldPrefix . "email" => $email);
        $result = $this->massDelete($where);

        return $result;
    }
}
