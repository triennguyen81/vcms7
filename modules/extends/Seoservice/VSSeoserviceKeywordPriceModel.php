<?php
/**
 * Class VSSeoserviceKeywordPriceModel
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSeoserviceKeywordPriceModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'seo_keyword_prices';
     protected $_primaryKey     = 'seo_keyword_prices_id';
     protected $_fieldPrefix    = 'seo_keyword_prices_';

     protected $_tableKeyword = TABLE_PREFIX.'seo_keywords';
     protected $_keywordPrefix = 'seo_keywords_';

     public function getItem($priceId = 0, $reload = false) {
         $price = parent::getItem($priceId, $reload);

         $modelKeyword = VSModel::load($this, 'Keyword');
         $keyword = $modelKeyword->getItem($price->getKeywordId());
         $price->setKeyword($keyword);

         $modelWebsite = VSModel::load($this, 'Website');
         $website = $modelWebsite->getItem($price->getWebsiteId());
         $price->setWebsite($website);

         return $price;
     }

     public function getTotalQuotationTimeByWebsiteId($websiteId = 0) {
         $data = $this->get(array(
             'DISTINCT('.$this->_fieldPrefix.'time)'
         ), array(
             $this->_fieldPrefix.'website_id' => $websiteId
         ));

         $quotationTimes = array();
         foreach($data as $row) {
             $quotationTimes[] = $row[$this->_fieldPrefix.'time'];
         }

         return $quotationTimes;
     }

     public function getQuotation($websiteId = 0, $quotationTime = 0) {
         $sql = 'SELECT * FROM '.$this->_tableName.' kp '.
            'LEFT JOIN '.$this->_tableKeyword.' k '.
            'ON k.'.$this->_keywordPrefix.'id=kp.'.$this->_fieldPrefix.'keyword_id';

         $condition = array();
         $condition[] = $this->_fieldPrefix.'website_id='.$websiteId;

         $quotationTime = intval($quotationTime);
         if(!empty($quotationTime)) $condition[] = $this->_fieldPrefix.'time='.$quotationTime;

         $sql .= ' WHERE '.VSString::implode(' AND ',$condition);
         $sql .= ' ORDER BY '.$this->_fieldPrefix.'volume DESC';

         $limit = VSSetting::s('seoservice_quotation_price_limit',200);
         $data = $this->getPagingByCustomSQL($sql,$limit,true);

         $modelKeyword = VSModel::load($this,'Keyword');
         foreach($data as $row) {
             $price = $this->parseEntity($row);
             $keyword = $modelKeyword->parseEntity($row);
             $price->setKeyword($keyword);
         }

         return $this->parseEntities($data);
     }

     public function getLastQuotationTimeByWebsiteId($websiteId = 0) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'website_id' => $websiteId
         ),'ORDER BY '.$this->_fieldPrefix.'created_at DESC LIMIT 0,1');

         if(empty($data)) return 0;

         $price = $this->parseEntity(current($data));

         return $price->getTime();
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
        //  $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPagingData($elements);
        //  $items = array();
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
