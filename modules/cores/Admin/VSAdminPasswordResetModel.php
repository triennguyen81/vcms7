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
     * Get password reset information by email.
     * @param  string $email
     * @return VSAdminPasswordResetEntity
     */
    public function getByEmail($email = "") {
        // In hour, default 1 day
        $expiredLimit = VSSetting::s('admin_reset_password_expired_limit',1);
        // First delete expired record
        $deleteSql = "DELETE FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."created_at < (NOW() - INTERVAL ? HOUR)";
        $this->query($deleteSql,array($expiredLimit));

        if(empty($email)) {
            throw new VSException("Không xác định được thông tin email",'admin_reset_password_empty_email');
        }

        // Then get the last record matched email
        $data = $this->get(array(),array(
            $this->_fieldPrefix."email" => $email
        ),"ORDER BY ".$this->_primaryKey." DESC LIMIT 0,1");

        if(empty($data)) {
            throw new VSException(
                "Thông tin phục hồi mật khẩu với email mà bạn cung cấp không tồn tại hoặc đã hết hiệu lực",
                'admin_reset_password_no_record'
            );
        }

        $reset = $this->parseEntity(current($data));

        return $reset;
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
