<?php
/**
 * Class VSUserVerifyModel
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */
class VSUserVerifyModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'user_email_verify';
    protected $_primaryKey     = 'user_email_verify_id';
    protected $_fieldPrefix    = 'user_email_verify_';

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
     * Remove all verify token by email.
     *
     * @param string $email
     * @return void
     */
    public function removeByEmail($email = '') {
        return $this->massDelete([
            $this->_fieldPrefix.'email' => $email
        ]);
    }

    /**
     * Overwrite method.
     *
     * @param array $data
     * @param array $options
     * @return void
     */
    public function add($data = [], $options = []) {
        $data['token'] = VSPassword::hash($data['token']);
        return parent::add($data, $options);
    }

    /**
     * Get verify data by specified email.
     *
     * @param string $email
     * @return VSEntity|null
     */
    public function getByEmail($email = ''):?VSEntity {
        // In hour, default 1 day
        $expiredLimit = VSSetting::s('user_verify_expired_limit',24);
        // First delete expired record
        $deleteSql = 'DELETE FROM '.$this->_tableName.
            ' WHERE '.$this->_fieldPrefix.'created_at < (NOW() - INTERVAL ? HOUR)';
        $this->query($deleteSql,[$expiredLimit]);
        // Then get the last record matched email
        $data = $this->get([], [
            $this->_fieldPrefix.'email' => $email
        ],'ORDER BY '.$this->_primaryKey.' DESC LIMIT 0,1');

        if(empty($data)) {
            throw new VSException(
                'Thông tin để xác thực email mà bạn cung cấp không tồn tại hoặc đã hết hiệu lực',
                'user_verify_email_no_record'
            );
        }

        $verify = $this->parseEntity(VSArray::first($data));

        return $verify;
    }

    public function removePasswordReset($email)
    {
        $where  = [$this->_fieldPrefix . 'email' => $email];
        $result = $this->massDelete($where);

        return $result;
    }
}
