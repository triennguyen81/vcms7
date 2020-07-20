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
    
    protected $_tableOwner = TABLE_PREFIX.'sellers_products';
    protected $_prefixOwner = 'sellers_products_';

    public $modelOwner = null;

    public $seller = null;

    /**
     * Load seller of specified product
     *
     * @param VSProductEntity $product
     * @return array|null
     */
    public function loadSellers(VSProductEntity $product):?array {
        $data = $this->get([], [
            $this->_prefixOwner.'product_id' => $product->getId()
        ], '', $this->_tableOwner);

        if(empty($data)) return null;
        
        $sellerIds = [];
        foreach($data as $row) {
            $sellerIds[] = $row[$this->_prefixOwner.'seller_id'];
        }

        $sellers = $this->modelSeller->getByIds($sellerIds);
        $product->setSellers($sellers);

        return $sellers;
    }

    /**
     * Get list of products by specified configuration of attributes and not added to parent product.
     *
     * @param int $productId
     * @param array $attributeIds
     * @return void
     */
    public function getByConfiguration($productId, $attributeIds = [], $filters = []) {
        if(empty($attributeIds)) return [];

        $tableAttributeObject = TABLE_PREFIX.'attributes_objects';
        $prefixAttributeObject = 'attributes_objects_';

        $sql = 'SELECT p.* FROM '.$this->_tableName.' p
            RIGHT JOIN '.$tableAttributeObject.' ao
                ON ao.'.$prefixAttributeObject.'object_id = p.'.$this->_primaryKey.'
            RIGHT JOIN '.$this->_tableOwner.' po
                ON po.'.$this->_prefixOwner.'product_id = p.'.$this->_primaryKey.'
            WHERE po.'.$this->_prefixOwner.'seller_id = '.$this->seller->getId().'
                AND po.'.$this->_prefixOwner.'type = 1
                AND ao.'.$prefixAttributeObject.'attribute_id IN ('.VSString::implode(',', $attributeIds).')
                AND ao.'.$prefixAttributeObject.'object_type = '.$this->doQuote('ProductUser').'
                AND p.'.$this->_fieldPrefix.'type IN ('.VSProductType::VIRTUAL.','.VSProductType::SIMPLE.')
                AND p.'.$this->_primaryKey.' NOT IN (
                    SELECT '.$this->_prefixConfigurableProduct.'item_id FROM '.$this->_tableConfigurableProduct.'
                    WHERE '.$this->_prefixConfigurableProduct.'product_id = '.intval($productId).'
                )
            GROUP BY ao.'.$prefixAttributeObject.'object_id';
        
        $limit = !empty(intval($filters['limit']))?$filters['limit']:VSSetting::s('product_public_pagesize', 12);
        $paging = !empty(boolval($filters['paging']))?boolval($filters['paging']):true;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
        
        return $this->parseEntities($data);
    }

    public function remove($productId = 0) {
        if(!$this->modelOwner->hasProductId($this->seller, $productId)) {
            throw new VSException(
                'Bạn đang xóa sản phẩm không thuộc quyền sở hữu của bạn',
                'product_deaddlete_not_owned'
            );
        }

        return parent::remove($productId);
    }

    /**
     * Get list of products by specified seller.
     *
     * @param VSUserEntity $user
     * @param array $filters
     * @return array
     */
    public function getBySeller(VSMarketplaceEntity $profile, $filters = []):array {
        $sql = 'SELECT p.* FROM '.$this->_tableName.' p
            RIGHT JOIN '.$this->_tableOwner.' o
                ON o.'.$this->_prefixOwner.'product_id = p.'.$this->_primaryKey.'
            WHERE o.'.$this->_prefixOwner.'seller_id = '.$profile->getId();
        if (isset($filters['ignore_ids']) && !empty($filters['ignore_ids'])) {
                $sql .= " AND p." . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
            }
        $sql .= ' ORDER BY p.'.$this->_primaryKey.' DESC';
        
        $limit = !empty(intval($filters['limit']))?$filters['limit']:VSSetting::s('marketplace_product_public_pagesize', 12);
        $paging = !empty(boolval($filters['paging']))?$filters['paging']:true;
        //echo($sql);exit;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        if(empty($data)) return [];

        $products = $this->parseEntities($data);
        // Get categories
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelCategoryObject->mapItems($products, $modelCategory->getByModule('product'));

        return $products;
    }

    public function edit($productId = 0, $data = []) {
        // First check if this user is the owner
        if(!$this->modelOwner->hasProductId($this->seller, $productId)) {
            throw new VSException(
                'Không tìm thấy sản phẩm để thực hiện chỉnh sửa',
                'product_edit_not_owned'
            );
        }

        return parent::edit($productId, $data, ['add_file' => true]);
    }

    /**
     * Override function to add owner relation ship of products as configuration.
     *
     * @param int $productId
     * @param array $data
     * @return array
     */
    protected function _addConfiguration($productId, $data = []) {
        $productIds = parent::_addConfiguration($productId, $data);
        foreach($productIds as $productId) {
            // Add owner relation ship
            $this->modelOwner->add([
                'product_id' => $productId,
                'seller_id' => $this->seller->getId()
            ]);
        }

        return $productIds;
    }

    /**
     * Add product of logged in user
     *
     * @param array $data
     * @return VSEntity
     */
    public function add($data = [], $options = []):VSEntity {
        // First normally add like backend process
        $productId = parent::add($data, $options);
        $product = $this->getItem($productId);
        // Add owner relation ship
        $this->modelOwner->add([
            'product_id' => $productId,
            'seller_id' => $this->seller->getId()
        ]);

        return $product;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity->setModuleName('Product');
        
        $this->modelSeller = VSModel::load('Marketplace');
        $this->seller = $this->modelSeller->loadSellerProfileByUser(VSUserLoginHandler::getUser());
        $this->modelOwner = VSModel::load($this, 'SellerProduct');
    }
}
