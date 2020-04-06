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
    protected $_tableName = TABLE_PREFIX . 'seller_api_keys';
    protected $_primaryKey = 'seller_api_keys_id';
    protected $_fieldPrefix = 'seller_api_keys_';

    /**
     * Override method.
     *
     * @param array $data
     * @param array $options
     * @return int
     */
    public function add($data = [], $options = []):int {
        if(strlen($data['address'])) {
            VSAlert::setWarning(VSString::format(
                $this->lang->t('marketplace_seller_address_too_long', 'Địa chỉ bạn nhập quá dài, hệ thống cắt ngắn còn <b>%d</b> ký tự.'),
                128
            ));
        }
        
        $data['address'] = VSString::safeTruncate($data['address'], 128, '');

        $addressId = parent::add($data, $options);

        return $addressId;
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
    public function getBySellerId($sellerId = 0){
        if($sellerId == 0) return false;
        $sql = "select * from ". $this->_tableName . " where ". $this->_fieldPrefix ."seller_id =".$sellerId;
        $data = $this->query($sql);
        if(empty($data)) return false;
        
        $api=$this->parseEntity(VSArray::first($data));
        return $api;
    }
}
