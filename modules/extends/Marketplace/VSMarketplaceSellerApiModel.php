<?php
/**
 * Class VSMarketplacePublicModel
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMarketplaceSellerApiModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'seller_apis';
    protected $_primaryKey = 'seller_apis_id';
    protected $_fieldPrefix = 'seller_apis_';

    /**
     * API authenticating by specified code and key.
     *
     * @param array $data
     * @return VSEntity|null
     */
    public function verify($data = []):?VSEntity {
        if(empty($data['code']) || empty($data['key'])) {
            throw new VSExceptionAuthenticationError('Data have empty code or key to authenticate');
        }

        $api = $this->getByCode($data['code']);
        if(null === $api) {
            throw new VSExceptionAuthenticationError('No record found: Make sure you have registered API and provide valid code.');
        }

        if(!VSPassword::verify($data['key'], $api->getKey())) {
            throw new VSExceptionAuthenticationError('Authentication failed: Make sure you provide correct API key.');
        }

        return $api;
    }

    public function getByCode($code = '') {
        if(empty($code)) return null;

        $data = $this->first([], [
            $this->_fieldPrefix.'code' => $code
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    /**
     * Update Seller api key.
     *
     * @param VSMarketplaceEntity $seller
     * @param string $key
     * @return void
     */
    public function updateSellerAPI(VSMarketplaceEntity $seller, $code = '', $key = '') {
        if(empty($code) || !is_string($code) || empty($key) || !is_string($key)) throw new VSException('Code & Key are empty or wrong format to update');

        $api = $this->getBySeller($seller);
        
        return $this->edit($api->getId(), [
            'code' => $code,
            'key' => $key
        ]);
    }

    /**
     * Check if there is api key created for specified seller id.
     *
     * @param integer $sellerId
     * @return boolean
     */
    public function hasApi($sellerId = 0):bool {
        return $this->count(
            $this->_fieldPrefix.'seller_id = '.intval($sellerId)
        ) > 0;
    }

    public function getBySeller(VSMarketplaceEntity $seller):?VSEntity {
        $data = $this->first([],[
            $this->_fieldPrefix.'seller_id' => $seller->getId()
        ]);
        
        if(empty($data)) return null;

        return $this->parseEntity($data);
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
