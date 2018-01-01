<?php
/**
 * Class VSAdminFailedLoginModel
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMs 7.0, Admin 1.0
 */
class VSAdminFailedLoginModel extends VSModelBackend
{
    private static $__instance  = null;
    protected $_tableName       = TABLE_PREFIX . 'admin_failed_logins';
    protected $_fieldPrefix     = 'admin_failed_logins_';
    protected $_primaryKey      = 'admin_failed_logins_id';

    /**
     * Time frame in minute to get recent failed login
     * @var integer
     */
    private $__timeFrame        = 5;
    /**
     * Throttle settings for failed login.
     * @var array (failed login time => seconds)
     */
    private $__throttleSettings = array(3 => 300, 5 => 1800, 10 => 3600);

    /**
     * Load failed login to list of admins.
     * @param  array  $admins - List of VSAdminEntity.
     * @return array - List of VSFailedLoginEntity.
     */
    public function loadByAdmins($admins = array()) {
        if(empty($admins)) return array();
        
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'admin_id IN ('.VSString::implode(',', VSArray::keys($admins)).')
            ORDER BY '.$this->_fieldPrefix.'lock_until DESC, '.$this->_primaryKey.' DESC';
        $data = $this->query($sql);

        $failedLogins = [];
        foreach($data as $row) {
            $failedLogin = $this->parseEntity($row);
            $failedLogins[$failedLogin->getId()] = $failedLogin;

            if(!isset($admins[$failedLogin->getAdminId()])) continue;

            $admins[$failedLogin->getAdminId()]->addFailedLogin($failedLogin);
        }

        return $failedLogins;
    }

    /**
     * Get last failed login.
     * @param  integer $adminId - Admin id.
     * @return VSAdminFailedLoginEntity  - Or false if no failed login.
     */
    public function getLast($adminId = 0)
    {
        $data = $this->first(array(), array($this->_fieldPrefix . 'admin_id' => intval($adminId)));

        if (empty($data)) {
            return false;
        }

        $item = $this->parseEntity($data);

        return $item;
    }

    /**
     * Get recent failed login within time frame setting of an admin.
     * @param  integer $adminId
     * @return integer - Number of login within time frame.
     */
    public function getRecentFailedNumber($adminId = 0)
    {
        $result = $this->count($this->_fieldPrefix . 'admin_id=' . intval($adminId) . ' AND ' .
            $this->_fieldPrefix . 'attempted_at > DATE_SUB(NOW(), INTERVAL ' . $this->__timeFrame . ' MINUTE)');

        return $result;
    }

    /**
     * Save failed login of admin.
     * @param  integer $adminId   - Admin id.
     * @param  integer $lockUntil - Lock until time.
     * @return integer - Record id.
     */
    public function save($adminId = 0, $lockUntil = 0)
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
        // If lock until is not specified. Make it current time
        if (empty($lockUntil)) {
            $lockUntil = time();
        }

        $newLockUntil = date(VSDateTime::DB_DATETIME, $lockUntil + $secondToLock);

        $ipAddress       = VSSystem::ipAddress();
        $failedLoginData = array(
            $this->_fieldPrefix . 'admin_id'   => $adminId,
            $this->_fieldPrefix . 'ip_address' => $ipAddress,
            $this->_fieldPrefix . 'lock_until' => $newLockUntil,
        );

        $result = $this->insert($failedLoginData);

        return $result;
    }

    /**
     * Remove failed login tracking record by admin id.
     * @param  integer $adminId
     * @return mixed - Boolean false if fail or number of affected rows.
     */
    public function removeByAdminId($adminId = 0)
    {
        if (empty($adminId)) {
            return;
        }

        return $this->massDelete(array($this->_fieldPrefix . 'admin_id' => intval($adminId)));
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
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
