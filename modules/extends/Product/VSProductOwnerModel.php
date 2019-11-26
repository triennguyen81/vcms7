<?php
/**
 * Class VSProductOwnerModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSProductOwnerModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'product_owners';
    protected $_primaryKey     = 'product_owners_id';
    protected $_fieldPrefix    = 'product_owners_';

    public function hasProductId(VSUserEntity $user, $productId = 0) {
        return $this->count(
            $this->_fieldPrefix.'owner_id = '.$user->getId().' AND '.
            $this->_fieldPrefix.'product_id = '.intval($productId)
        ) > 0;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
