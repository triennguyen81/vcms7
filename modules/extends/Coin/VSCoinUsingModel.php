<?php
/**
 * Class VSCoinUsingModel
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCoinUsingModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'coin_usings';
     protected $_primaryKey     = 'coin_usings_id';
     protected $_fieldPrefix    = 'coin_usings_';
     //protected $_multipleCategory = true;

     public function hasUsing($userId = 0) {
         $result = $this->count(
            $this->_fieldPrefix."user_id=".intval($userId).
            " AND ".$this->_fieldPrefix."order_id IS NULL"
        );

        if($result > 0) return true;

        return false;
     }

     public function getByOrderId($orderId = 0) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'order_id' => $orderId,
         ));

         if(empty($data)) return false;

         $coinUsing = $this->parseEntity(current($data));

         return $coinUsing;
     }

     /**
      * Get coin using for cart.
      * @param  integer $userId
      * @return mixed - VSCoinUsingEntity or false.
      */
     public function getByUserId($userId = 0) {
         if(empty($userId)) {
             throw new VSException(
                "Không xác định được thông tin tài khoản của bạn để sử dụng xu",
                'coin_using_unidentify_user'
            );
         }

         $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."user_id=".intval($userId).
            " AND ".$this->_fieldPrefix."order_id IS NULL". // Not load finished order
            " ORDER BY ".$this->_fieldPrefix."order_id LIMIT 0,1";
         $data = $this->query($sql);

         if(empty($data)) return false;

         $coinUsing = $this->parseEntity(current($data));

         return $coinUsing;
     }

     /**
      * Override method of parent.
      * @param  array $data
      */
     public function add($data = array()) {
         $userId = $data['user_id'];
         if(empty($userId)) {
             throw new VSException(
                "Không xác định được thông tin tài khoản của bạn để sử dụng xu",
                'coin_using_unidentify_user'
            );
         }

         if($this->hasUsing($userId)) {
             $coinUsing = $this->getByUserId($userId);
             $coinUsing->setAmount($coinUsing->getAmount()+$data['amount']);
             $data = $this->parseData($coinUsing);
             parent::edit($coinUsing->getId(),$data);

             return $coinUsing->getId();
         }

         $coinUsingId = parent::add($data);

         return $coinUsingId;
     }

    /**
      * Get instance of object for Singleton.
      * @return $__instance - Instance of object.
      */
     public static function getInstance()
     {
         if (null === self::$__instance) {
             self::$__instance = new self();
         }

         return self::$__instance;
     }

     /**
      * Class constructor. A model need to load an enity.
      */
     public function __construct()
     {
         parent::__construct();
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     public function getAll($active = false)
     {
         $elements = array();
         $data     = $this->getPagingData($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
