<?php
/**
 * Class VSProductUserModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once VS_EXTEND_PATH . DS . 'Product'.DS.'VSProductModel' . PHP_EXT;
require_once VS_EXTEND_PATH . DS . 'Product'. DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSMarketplaceProductModel extends VSProductModel
{
    private static $__instance = null;

    protected $_tableName = TABLE_PREFIX.'product_import_trackings';
    protected $_fieldPrefix = 'product_import_trackings_';
    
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
    }
}
