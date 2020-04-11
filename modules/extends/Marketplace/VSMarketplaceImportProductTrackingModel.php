<?php
/**
 * Class VSMarketplaceImportProductTrackingModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

// require_once VS_EXTEND_PATH . DS . 'Product'.DS.'VSProductModel' . PHP_EXT;
// require_once VS_EXTEND_PATH . DS . 'Product'. DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSMarketplaceImportProductTrackingModel extends VSModelBackend
{
    private static $__instance = null;

    protected $_tableName = TABLE_PREFIX.'product_import_trackings';
    protected $_fieldPrefix = 'product_import_trackings_';
    
    protected $_tableProduct = TABLE_PREFIX.'products';
    protected $_prefixProduct = 'products_';

    public function hasSku($sku = '') {
        return $this->count(
            $this->_fieldPrefix.'sku = '.$this->doQuote($sku)
        ) > 0;
    }

    public function getBySku($sku = '') {
        $sql = 'SELECT p.* FROM '.$this->_tableName.' pit
            LEFT JOIN '.$this->_tableProduct.' p
                ON p.'.$this->_prefixProduct.'id = pit.'.$this->_fieldPrefix.'product_id
            WHERE pit.'.$this->_fieldPrefix.'sku = '.$this->doQuote($sku).'
            ORDER BY p.'.$this->_prefixProduct.'id DESC LIMIT 0,1';
        $data = $this->query($sql);

        if(empty($data)) return null;
        
        $modelProduct = VSModel::load('Product');
        
        return $modelProduct->parseEntity(VSArray::first($data));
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

        $this->_entity = VSEntity::load($this);
    }
}
