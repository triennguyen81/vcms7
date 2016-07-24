<?php
/**
 * Class VSPermission
 * This class is mainly use for Twig custom tag hasperm. Class store in library
 * to save resource of global use.
 * @category Library
 * @package Permission
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
 class VSPermission extends VSModelBackend
{
    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . 'permissions';
    protected $_primaryKey  = 'permissions_id';
    protected $_fieldPrefix = 'permissions_';

    /**
     * GetInstance
     * @return $instance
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

    public function getAll($active=false)
    {
        $where = array();
        if($active) $where[$this->_fieldPrefix.'status'] = 1;

        $permissionsData = $this->get(array(), array(), "ORDER BY permissions_path");
        foreach ($permissionsData as $k => $v) {
            $permissionItem = clone $this->_entity->init($v);
            $this->_items[$permissionItem->getId()] = $permissionItem;
        }

        return $this->_items;
    }
}
