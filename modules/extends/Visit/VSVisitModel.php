<?php
/**
 * Class VSVisitModel
 * @category Module
 * @package Visit
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Visit 1.0
 */

class VSVisitModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'visits';
     protected $_primaryKey     = 'visits_id';
     protected $_fieldPrefix    = 'visits_';

     /**
      * Check if there is active cookie on visiting records.
      * The active cookie mean cookie that has not expired by session visit tracking specification.
      * Currently default is 30 mins.
      * @param  string  $cookie
      * @return boolean
      */
     public function hasActiveCookie($cookie = '') {
         $this->count($this->_fieldPrefix.'cookie = '.$this->doQuote($cookie));
     }

     public function tracking() {
         $cookie = VSCookie::system();

         if(!$this->hasActiveCookie($cookie)) {
             $data = [
                 'cookie' => VSCookie::system(),
                 'ip' => VSRequest::ip(),
                 'user_agent' => VSRequest::agent()
             ];
         }



         $dataPage = [
             'visit_id' => $visit->getId(),
             'page' => VSRequest::uri()
         ];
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
     //     $data     = $this->getPaging($elements);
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
