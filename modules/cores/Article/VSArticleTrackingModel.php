<?php
/**
 * Class VSArticleTrackingModel
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Article 1.5
 */

class VSArticleTrackingModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'article_tracking';
     protected $_primaryKey     = 'article_tracking_id';
     protected $_fieldPrefix    = 'article_tracking_';
     //protected $_multipleCategory = true;

     /**
      * Load tracking data to articles.
      * @param  array  $articles
      * @return array - Tracking data.
      */
     public function loadByArticles($articles = []):array {
         if(empty($articles)) return [];

         $sql = 'SELECT atk.'.$this->_fieldPrefix.'article_id, SUM(atk.'.$this->_fieldPrefix.'views) AS '.$this->_fieldPrefix.'views
            FROM '.$this->_tableName.' atk
            WHERE atk.'.$this->_fieldPrefix.'article_id IN ('.VSString::implode(',', VSArray::parseInt( VSArray::keys($articles))).')
            GROUP BY atk.'.$this->_fieldPrefix.'article_id';
         $data = $this->query($sql);

         $trackings = [];
         $count = 1;
         foreach($data as $row) {
             $row[$this->_fieldPrefix.'id'] = $count;
             $tracking = $this->parseEntity($row);
             $articles[$tracking->getArticleId()]->setTracking($tracking);

             $trackings[$tracking->getId()] = $tracking;
             $count++;
         }

         return $trackings;
     }

     /**
      * Increase view for an article.
      * @param  VSArticleEntity $article
      * @return VSArticleViewEntity
      */
     public function increase(VSArticleEntity $article) {
         // Get today view
         $today = VSDateTime::create()->format('Y-m-d');
         $data = $this->get([], [
             $this->_fieldPrefix.'article_id' => $article->getId(),
             $this->_fieldPrefix.'date' => $today
         ]);

         if(empty($data)) {
             $trackingData = [
                 'article_id' => $article->getId(),
                 'views' => 1,
                 'date' => $today
             ];

             $trackingId = $this->add($trackingData);
             return $this->getItem($trackingId);
         }

         $trackingData = VSArray::first($data);
         $trackingData[$this->_fieldPrefix.'views']++;
         $tracking = $this->parseEntity($trackingData);
         $this->edit($tracking->getId(), ['views' => $tracking->getViews()]);

         $article->setTracking($tracking);

         return $tracking;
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
        //  $elements = [];
        //  $where    = [$this->_fieldPrefix . '' => ];
        //  if ($active) {
        //      $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPagingData($elements);
        //  $items = [];
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
         //
        //  $this->_items = array_merge($items, $this->_items);
         //
        //  return $items;
     }
}
