<?php
/**
 * Class VSPermission
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 */

class VSPermission extends VSModelBackend
{
    protected $_tableName      = TABLE_PREFIX . 'permissions';
    protected $_primaryKey     = 'permissions_id';
    protected $_fieldPrefix    = 'permissions_';
    private static $__instance = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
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

    public function getAll($active = false)
    {
        $where = array();
        if ($active) {
            $where[$this->_fieldPrefix . 'status'] = 1;
        }

        $permissionsData = $this->get(array(), array(), "ORDER BY permissions_path");
        foreach ($permissionsData as $k => $v) {
            $permissionItem                         = clone $this->_entity->init($v);
            $this->_items[$permissionItem->getId()] = $permissionItem;
        }

        return $this->_items;
    }
}
