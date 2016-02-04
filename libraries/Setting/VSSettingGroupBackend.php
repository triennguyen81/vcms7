<?php
/**
 * Class VSSettingGroupBackend
 */

class VSSettingGroupBackend extends VSModelBackend
{
    protected $_tableName      = TABLE_PREFIX . 'setting_groups';
    protected $_primaryKey     = 'setting_groups_id';
    private static $__settings = array();
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (self::$__instance === null) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        //$this->_entity = clone VSEntity::getInstance()->load($this, 'VSSettingGroupEntity');
    }

    /*public function __call($method, $args) {
    return self::processCall($method, $args);
    }

    public static function __callStatic($method, $args) {
    return self::processCall($method, $args);
     */

    public function getAllABC($groupKey, $key, $value, $module = '')
    {
        $listAllGroups = $this->all();
        $group         = $this->_entity->init($listAllGroups);
        ddd($group);
    }

}
