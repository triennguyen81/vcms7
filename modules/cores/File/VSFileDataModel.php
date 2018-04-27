<?php
/**
 * Class VSFileDataModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

class VSFileDataModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'file_data';
    protected $_primaryKey     = 'file_data_id';
    protected $_fieldPrefix    = 'file_data_';
    //protected $_multipleCategory = true;

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
