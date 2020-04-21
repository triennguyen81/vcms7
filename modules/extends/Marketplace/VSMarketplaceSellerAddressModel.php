<?php
/**
 * Class VSMarketplacePublicModel
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMarketplaceSellerAddressModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'seller_addresses';
    protected $_primaryKey = 'seller_addresses_id';
    protected $_fieldPrefix = 'seller_addresses_';

    /**
     * Override method.
     *
     * @param array $data
     * @param array $options
     * @return int
     */
    public function add($data = [], $options = []):int {
        $addressMaxLength = 128;
        if(strlen($data['address']) > $addressMaxLength) {
            VSAlert::setWarning(VSString::format(
                $this->lang->t('marketplace_seller_address_too_long', 'Địa chỉ bạn nhập quá dài, hệ thống cắt ngắn còn <b>%d</b> ký tự.'),
                $addressMaxLength
            ));
        }
        
        $data['address'] = VSString::safeTruncate($data['address'], $addressMaxLength, '');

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
}
