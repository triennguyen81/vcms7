<?php
/**
 * Class VSVisitModel
 * @category Module
 * @package Visit
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Visit 1.0
 */

require_once __DIR__.DS.'VSVisitStatistic'.PHP_EXT;

class VSVisitModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'visits';
     protected $_primaryKey     = 'visits_id';
     protected $_fieldPrefix    = 'visits_';

     public $modelPage = null;

     private $__sessionTimeout = 30;

     public function getStatistic() {
         $stats = new VSVisitStatistic();
         // Total
         $stats->setTotal($this->count());

         // Total active session
         $stats->setTotalActive($this->count(
             $this->_fieldPrefix.'updated_at >= (NOW() - INTERVAL '.$this->__sessionTimeout.' MINUTE)'
         ));

         // Count online today
         $tomorrowStartTime = clone $todayStartTime = VSDateTime::createTodayAtStartTime();
         $tomorrowStartTime = $tomorrowStartTime->addDay(1);
         $totalToday = $this->count($this->_fieldPrefix.'updated_at
            BETWEEN '.$this->doQuote($todayStartTime->format(VSDateTime::DB_DATETIME)).'
            AND '.$this->doQuote($tomorrowStartTime->format(VSDateTime::DB_DATETIME))
         );
         $stats->setTotalToday($totalToday);

         // Count online this week
         $beginningOfWeek = VSDateTime::createAtBegginingOfWeek();
         $endOfWeek = VSDateTime::createAtEndOfWeek();
         $totalThisWeek = $this->count($this->_fieldPrefix.'updated_at
            BETWEEN '.$this->doQuote($beginningOfWeek->format(VSDateTime::DB_DATETIME)).'
            AND '.$this->doQuote($endOfWeek->format(VSDateTime::DB_DATETIME))
         );
         $stats->setTotalThisWeek($totalThisWeek);

         return $stats;
     }

     /**
      * Check if there is active cookie on visiting records.
      * The active cookie mean cookie that has not expired by session visit tracking specification.
      * Currently default is 30 mins.
      * @param  string  $cookie
      * @return boolean
      */
     public function hasActiveCookie($cookie = '') {
         return $this->count($this->_fieldPrefix.'cookie = '.$this->doQuote($cookie).'
            AND '.$this->_fieldPrefix.'updated_at >= (NOW() - INTERVAL '.$this->__sessionTimeout.' MINUTE)') > 0;
     }

     public function getActiveByCookie($cookie = '') {
         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'cookie = '.$this->doQuote($cookie).'
            AND '.$this->_fieldPrefix.'updated_at >= (NOW() - INTERVAL ? MINUTE)
            ORDER BY '.$this->_fieldPrefix.'updated_at DESC LIMIT 0,1';

         $data = $this->query($sql, [ $this->__sessionTimeout ]);

         if(empty($data)) return null;

         return $this->parseEntity(VSArray::first($data));
     }

     public function tracking() {
         // Get system cookie to identify unique user
         $cookie = VSCookie::system();
         // Check if there is active record with the cookie
         if(!$this->hasActiveCookie($cookie)) {
             // If no, the record should be insert
             $dataVisit = [
                 'cookie' => VSCookie::system(),
                 'ip' => VSRequest::ip(),
                 'user_agent' => VSRequest::agent()
             ];

             $visitId = $this->add($dataVisit);
             $visit = $this->getItem($visitId);
         } else {
             $visit = $this->getActiveByCookie($cookie);
             $views = $visit->getViews()+1;

             $this->edit($visit->getId(), [
                 'views' => $views // Currently the view just for triggering session update
             ]);
         }

         $dataPage = [
             'visit_id' => $visit->getId(),
             'path' => VSRequest::uri(),
             'method' => VSRequest::method()
         ];

         $this->modelPage->add($dataPage);

         return $visit;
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

         $this->modelPage = VSModel::load($this, 'Page');

         $this->__sessionTimeout = intval(VSSetting::s('visit_session_timeout', 30));
         if(empty($this->__sessionTimeout)) $this->__sessionTimeout = 30;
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
