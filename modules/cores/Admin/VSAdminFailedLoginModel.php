<?php
/**
 * Class VSAdminFailedLoginModel
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSAdminFailedLoginModel extends VSModelBackend
{
    private static $__instance  = null;
    protected $_tableName       = TABLE_PREFIX . 'admin_failed_logins';
    protected $_fieldPrefix     = 'admin_failed_logins_';
    protected $_primaryKey      = 'admin_failed_logins_id';
    private $__timeFrame        = 5; // Time frame in minute to get recent failed login
    private $__throttleSettings = array(3 => 300, 5 => 1800, 10 => 3600);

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

    public function getLast($adminId = 0)
    {
        $data = $this->first(array(), array($this->_fieldPrefix . "admin_id" => intval($adminId)));

        if (empty($data)) {
            return false;
        }

        $item                         = $this->_entity->init($data);
        $this->_items[$item->getId()] = $item;

        return $item;
    }

    public function getRecentFailedNumber($adminId = 0)
    {
        $result = $this->count($this->_fieldPrefix . "admin_id=" . intval($adminId) . " AND " .
            $this->_fieldPrefix . "attempted_at > DATE_SUB(NOW(), INTERVAL " . $this->__timeFrame . " MINUTE)");

        return $result;
    }

    public function addFailedLogin($adminId = 0, $lockUntil = 0)
    {
        if (empty($adminId)) {
            return;
        }

        // Calculate lock until time
        $recentFailedNumber = $this->getRecentFailedNumber($adminId);
        $throttleSettings   = $this->__throttleSettings;
        krsort($throttleSettings);

        $secondToLock = 0;
        foreach ($throttleSettings as $attemptedTime => $second) {
            if ($recentFailedNumber >= $attemptedTime) {
                $secondToLock = $second;
                break;
            }
        }

        if (empty($lockUntil)) {
            $lockUntil = time();
        }

        $newLockUntil = date('Y-m-d H:i:s', $lockUntil + $secondToLock);

        $ipAddress       = VSString::ipAddress();
        $failedLoginData = array(
            $this->_fieldPrefix . 'admin_id'   => $adminId,
            $this->_fieldPrefix . 'ip_address' => $ipAddress,
            $this->_fieldPrefix . 'lock_until' => $newLockUntil,
        );

        $result = $this->insert($failedLoginData);
    }

    public function deleteFailedLogin($adminId = 0)
    {
        if (empty($adminId)) {
            return;
        }

        $this->massDelete(array($this->_fieldPrefix . 'admin_id' => intval($adminId)));
    }
}
