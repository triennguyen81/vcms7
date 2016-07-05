<?php
/**
 * Class VSMenuCustomLinkModel
 */

class VSMenuCustomLinkModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'menus_custom_links';
    protected $_primaryKey     = 'menus_custom_links_id';
    protected $_fieldPrefix    = 'menus_custom_links_';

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
