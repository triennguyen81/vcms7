<?php
/**
 * Class VSProductOwnerModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMarketplaceSellerProductModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'sellers_products';
    protected $_primaryKey     = 'sellers_products_id';
    protected $_fieldPrefix    = 'sellers_products_';

    /**
     * Check if user owned product and throw exception.
     *
     * @param VSUserEntity $user
     * @param integer $productId
     * @return void
     * @throws VSException
     */
    public function check(VSMarketplaceEntity $seller, $productId = 0) {
        if(!$this->hasProductId($seller, $productId)) {
            throw new VSException(
                'Bạn đang thao tác sản phẩm không thuộc sở hữu của mình',
                'product_action_not_owned'
            );
        }
    }
    
    public function hasProductId(VSMarketplaceEntity $seller, $productId = 0) {
        return $this->count(
            $this->_fieldPrefix.'seller_id = '.$seller->getId().' AND '.
            $this->_fieldPrefix.'product_id = '.intval($productId)
        ) > 0;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
