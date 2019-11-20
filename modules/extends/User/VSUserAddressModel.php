<?php
/**
 * Class VSUserModel
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSUserAddressModel extends VSModelBackend
{
    private $__instance = null;
    protected $_tableName   = TABLE_PREFIX . 'user_address';
    protected $_primaryKey  = 'user_address_id';
    protected $_fieldPrefix = 'user_address_';

    public function getByUserId($userId = 0) {
        $data = $this->get([],array(
            $this->_fieldPrefix.'user_id' => $userId
        ));

        if(empty($data)) return false;
        //$address = $this->parseEntity($data);
        //ddd($data);
        return $data;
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
        $this->_entity = VSEntity::getInstance()->load($this);
    }
    public function add($data=[]){
        $this->start();
        $addressId = parent::add($data);
        $this->end();
        return $addressId;
    }
    public function delete($id = 0)
    {
        parent::delete($id);
    }
}
