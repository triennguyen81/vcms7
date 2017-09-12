<?php
/**
 * Class VSSeoserviceKeywordModel
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

 class VSSeoserviceKeywordModel extends VSModelBackend {
      private static $__instance = null;
      protected $_tableName      = TABLE_PREFIX . 'seo_keywords';
      protected $_primaryKey     = 'seo_keywords_id';
      protected $_fieldPrefix    = 'seo_keywords_';
      //protected $_multipleCategory = true;

      public function getByName($name = '') {
          $keyword = $this->has($name);
          if (false === $keyword) {
              $keywordId = $modelKeyword->add(array(
                  'keyword' => $keywordName,
              ));

              $keyword = $this->getItem($keywordId);
          }

          return $keyword;
      }

      public function has($keyword = '') {
          if(empty(trim($keyword))) return true;

          $data = $this->get(array(),array(
              $this->_fieldPrefix.'keyword' => $keyword
          ));

          if(empty($result)) return false;

          return $this->parseEntity(current($data));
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
        //   $elements = array();
        //   $where    = array($this->_fieldPrefix . '' => );
        //   if ($active) {
        //       $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //   }
        //   $elements['where'] = $where;
        //   $elements['pagesize'] = ;
          //
        //   $data     = $this->getPaging($elements);
        //   $items = array();
        //   foreach ($data as $k => $v) {
        //       $item                     = clone $this->_entity->init($v);
        //       $items[$item->getId()] = $item;
        //   }
          //
        //   $this->_items = array_merge($items, $this->_items);
          //
        //   return $items;
      }
 }
