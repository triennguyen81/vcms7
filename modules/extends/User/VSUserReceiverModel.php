<?php
/**
 * Class VSUserModel
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSUserReceiverModel extends VSModelBackend
{
    private $__instance = null;
    protected $_tableName   = TABLE_PREFIX . 'user_order_receivers';
    protected $_primaryKey  = 'user_order_receivers_id';
    protected $_fieldPrefix = 'user_order_receivers_';

    public function getByUser(VSUserEntity $user) {
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'user_id' => $user->getId()
        ));

        if(empty($data)) return false;

        $receiver = $this->parseEntity(current($data));

        return $receiver;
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
}
