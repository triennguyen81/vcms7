<?php
/**
 * Class VSMarketplacePublicModel
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMarketplacePublicModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'sellers';
    protected $_primaryKey = 'sellers_id';
    protected $_fieldPrefix = 'sellers_';
    
    public $modelAddress;

    /**
     * Override method of VSModel method.
     *
     * @param array $data
     * @param VSEntity $item
     * @return VSEntity
     */
    public function parseInput($data = [], $item = null):VSEntity {
        $parsedItem = parent::parseInput($data, $item);

        if(!empty($data['address'])) {
            $parsedItem->setAddress(
                $this->modelAddress->parseInput($data['address'])
            );
        }

        return $parsedItem;
    }

    /**
     * Check user has been register as seller by user id.
     *
     * @param integer $userId
     * @return boolean
     */
    public function hasUserId($userId = 0):bool {
        return $this->count($this->_fieldPrefix.'user_id = '.intval($userId)) > 0;
    }

    /**
     * Add seller information.
     *
     * @param array $data
     * @param array $options
     * @return VSMarketplaceEntity
     */
    public function add($data = [], $options = []):VSMarketplaceEntity {
        // There must be user id specified to add seller information
        if(empty($data['user_id'])) {
            throw new VSException(__METHOD__.' - Invalid user id');
        }

        // Check if user has already registered
        if($this->hasUserId($data['user_id'])) {
            throw new VSException(
                'Tài khoản của bạn đã đăng ký bán hàng, vui lòng kiểm tra lại',
                'marketplace_add_seller_registered'
            );
        }

        $sellerId = parent::add($data, $options);
        $seller = $this->getItem($sellerId);
        // Add seller address
        $dataAddress = $data['address'];
        $dataAddress['seller_id'] = $sellerId;
        // Make this address is default
        $dataAddress['default'] = 1;
        // Load modal to add address
        $addressId = $this->modelAddress->add($dataAddress);
        
        // Need to code for adding Payoneer account information here

        return $seller;
    }

    /**
     * Load seller profile data by of an user.
     *
     * @param VSUserEntity $user
     * @return VSMarketplaceEntity|null
     */
    public function loadSellerProfileByUser(?VSUserEntity $user): ?VSMarketplaceEntity {
        if(null === $user) return null;
        
        $data = $this->first([], [
            $this->_fieldPrefix.'user_id' => $user->getId()
        ]);

        if(empty($data)) return null;

        $profile = $this->parseEntity($data);
        $user->setSellerProfile($profile);

        return $profile;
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

        $this->modelAddress = VSModel::load($this, 'SellerAddress');
    }
}
