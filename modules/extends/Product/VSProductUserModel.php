<?php
/**
 * Class VSProductUserModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'VSProductModel' . PHP_EXT;
require_once __DIR__ . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSProductUserModel extends VSProductModel
{
    private static $__instance = null;
    
    protected $_tableOwner = TABLE_PREFIX.'product_owners';
    protected $_prefixOwner = 'product_owners_';

    public $modelProduct = null;
    public $modelOwner = null;

    public $user = null;

    public function remove($productId = 0) {
        if(!$this->modelOwner->hasProductId($this->user, $productId)) {
            throw new VSException(
                'Bạn đang xóa sản phẩm không thuộc quyền sở hữu của bạn',
                'product_deaddlete_not_owned'
            );
        }

        return parent::remove($productId);
    }

    public function getByUser(VSUserEntity $user, $filters = []) {
        $sql = 'SELECT p.* FROM '.$this->_tableName.' p
            RIGHT JOIN '.$this->_tableOwner.' o
                ON o.'.$this->_prefixOwner.'product_id = p.'.$this->_primaryKey.'
            WHERE o.'.$this->_prefixOwner.'owner_id = '.$user->getId().'
            ORDER BY p.'.$this->_primaryKey.' DESC';

        $limit = !empty(intval($filters['limit']))?$filters['limit']:VSSetting::s('product_public_pagesize', 12);
        $paging = !empty(boolval($filters['paging']))?$filters['paging']:true;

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
        if(!$this->modelOwner->hasProductId($this->user, $productId)) {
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
                'type' => 1,
                'owner_id' => $this->user->getId()
            ]);
        }

        return $productIds;
    }

    /**
     * Add product of logged in user
     *
     * @param array $data
     * @return VSProductEntity
     */
    public function add($data = [], $options = []) {
        // First normally add like backend process
        $productId = parent::add($data, $options);
        $product = $this->getItem($productId);
        // Add owner relation ship
        $this->modelOwner->add([
            'product_id' => $product->getId(),
            'type' => 1,
            'owner_id' => $this->user->getId()
        ]);

        return $product;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity->setModuleName('Product');
        
        $this->modelProduct = VSModel::load('Product');
        $this->modelOwner = VSModel::load($this->modelProduct, 'Owner');

        $this->user = VSUserLoginHandler::getUser();
    }
}
