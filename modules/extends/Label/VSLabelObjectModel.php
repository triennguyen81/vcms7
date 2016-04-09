<?php
/**
 * Class VSCategoryObjectModel
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSCategoryObjectModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories_objects';
    protected $_primaryKey     = 'categories_objects_id';
    protected $_fieldPrefix    = 'categories_objects_';
    protected $_cTable         = TABLE_PREFIX . 'categories';
    protected $_cPrefix        = "categories_";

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
