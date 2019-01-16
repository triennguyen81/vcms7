<?php
/**
 * Class VSHospitalAuthModel
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1
 */

class VSHospitalAuthModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'hospital_booking_auths';
     protected $_primaryKey     = 'hospital_booking_auths_id';
     protected $_fieldPrefix    = 'hospital_booking_auths_';
     //protected $_multipleCategory = true;

     public function validate($email = '', $code = '') {
         $email = trim($email);
         $code = trim($code);

         if(empty($email) || empty($code)) {
             throw new VSException(__METHOD__.' - Email or code is empty to validate');
         }

         // First cleaning all expired
         $this->cleanExpire();
         $data = $this->first([], [
             $this->_fieldPrefix.'email' => $email,
             $this->_fieldPrefix.'code' => $code
         ]);

         if(empty($data)) {
             throw new VSException('Mã xác thực bạn nhập vào đã hết hạn hoặc không đúng', 'hospital_auth_no_data');
         }

         $this->removeByEmail($email);

         return true;
     }

     public function cleanExpire() {
         $timeout = abs(intval(VSSetting::s('hospital_auth_expire', 30)));
         if(empty($timeout)) $timeout = 30;

         $sql = 'DELETE FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'created_at <= (NOW() - INTERVAL ? MINUTE)';
         $this->query($sql, [$timeout]);

         return $this;
     }

     public function removeByEmail($email = '') {
         if(empty($email)) return;

         $this->massDelete([
            $this->_fieldPrefix.'email' => $email
         ]);

         return $this;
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

     // public function getAll($active = false)
     // {
     //     $elements = array();
     //     $where    = array($this->_fieldPrefix . '' => );
     //     if ($active) {
     //         $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
     //     }
     //     $elements['where'] = $where;
     //     $elements['pagesize'] = ;
     //
     //     $data     = $this->getPagingData($elements);
     //     $items = array();
     //     foreach ($data as $k => $v) {
     //         $item                     = clone $this->_entity->init($v);
     //         $items[$item->getId()] = $item;
     //     }
     //
     //     $this->_items = array_merge($items, $this->_items);
     //
     //     return $items;
     // }
}
