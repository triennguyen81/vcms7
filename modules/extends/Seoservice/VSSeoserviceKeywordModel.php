<?php
/**
 * Class VSSeoserviceKeywordModel
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

 class VSSeoserviceKeywordModel extends VSModelBackend {
      private static $__instance = null;
      protected $_tableName      = TABLE_PREFIX . 'seo_keywords';
      protected $_primaryKey     = 'seo_keywords_id';
      protected $_fieldPrefix    = 'seo_keywords_';
      //protected $_multipleCategory = true;

      /**
       * Get a keyword by specified name. If it does not existed, create it.
       * @param  string $name
       * @return VSSeoserviceKeywordEntity
       */
      public function getByName($name = '') {
          $keyword = $this->has($name);
          if (false === $keyword) {
              $keywordId = $this->add(array(
                  'keyword' => $name,
              ));

              $keyword = $this->getItem($keywordId);
          }

          return $keyword;
      }

      public function has($name = '') {
          $name = trim($name);
          if(empty($name)) return true;

          $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'keyword = '.$this->doQuote($name).' COLLATE utf8_bin
            LIMIT 0,1';

          $data = $this->query($sql);

          if(empty($data)) return false;

          return $this->parseEntity(VSArray::first($data));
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
        //   $data     = $this->getPagingData($elements);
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
