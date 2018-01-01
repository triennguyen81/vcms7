<?php
/**
 * Class VSAdminFailedLoginEntity
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Admin 1.0
 */
class VSAdminFailedLoginEntity extends VSEntity
{
    private static $__instance = null;
    /**
     * The lock until object.
     * @var VSDateTime
     */
    private $__lockUntil = null;

    /**
     * Get lock until object.
     * @return VSDateTime
     */
    public function lockUntil() {
        return $this->__lockUntil;
    }

    /**
     * Overwrite method of parent. @see VSEntity::init().
     * @param  array  $data         - Data to init the entity.
     * @param  string $fieldPrefix  - Object field prefix.
     * @return self
     */
    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        if(!empty($data[$fieldPrefix.'lock_until'])) {
            $this->__lockUntil = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $data[$fieldPrefix.'lock_until']);
        }
        
        return $this;
    }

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
    }
}
