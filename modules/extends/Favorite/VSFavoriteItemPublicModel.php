<?php
/**
 * Class VSFavoriteItemPublicModel
 * @category Module
 * @package Favorite
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSFavoriteItemPublicModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'favorite_items';
     protected $_primaryKey     = 'favorite_items_id';
     protected $_fieldPrefix    = 'favorite_items_';
     protected $_user = null;

     public function getObjectIdsByUser(VSUserEntity $user, $object = NULL) {
         $moduleName = VSModule::parseModuleName($object);

         $favorTable = TABLE_PREFIX."favorites";
         $favorPrefix = "favorites_";
         $sql = "SELECT DISTINCT(fi.".$this->_fieldPrefix."object_id) AS object_id,fi.".$this->_primaryKey." AS id FROM ".$this->_tableName." fi ".
            "RIGHT JOIN ".$favorTable." f ON f.".$favorPrefix."id=fi.".$this->_fieldPrefix."favorite_id ".
            "WHERE f.".$favorPrefix."user_id=".$user->getId();

        if(!empty($moduleName)) {
            $sql .= " AND ".$this->_fieldPrefix."object_type=".$this->doQuote($moduleName);
        }

        $data = $this->query($sql);
        if(empty($data)) return array();

        $objectIds = array();
        foreach($data as $row) {
            $objectIds[$row['object_id']] = $row['id'];
        }

        return $objectIds;
     }

     public function getByUser(VSUserEntity $user, $limit = 9, $paging = false) {
         $favorTable = TABLE_PREFIX."favorites";
         $favorPrefix = "favorites_";
         $sql = "SELECT fi.* FROM ".$this->_tableName." fi ".
            "RIGHT JOIN ".$favorTable." f ON f.".$favorPrefix."id=fi.".$this->_fieldPrefix."favorite_id ".
            "WHERE f.".$favorPrefix."user_id=".$user->getId();

        if(empty($limit)) $limit = 9;

        $data = $this->getPagingByCustomSQL($sql, $limit);

        if(empty($data)) return array();

        $objectIds = array();
        $favoriteItems = array();
        foreach($data as $row) {
            $favoriteItem = $this->parseEntity($row);
            $favoriteItems[$favoriteItem->getId()] = $favoriteItem;
            $objectIds[$favoriteItem->getObjectType()][] = $favoriteItem->getObjectId();
        }

        $objects = array();
        foreach($objectIds as $moduleName => $ids) {
            if(empty($moduleName)) continue;

            $model = VSModel::getInstance()->load($moduleName);
            $objects[$moduleName] = $model->getByIds($ids);
        }

        foreach($favoriteItems as $key => $favoriteItem) {
            if(!isset($objects[$favoriteItem->getObjectType()][$favoriteItem->getObjectId()])) {
                unset($favoriteItems[$key]);
                continue;
            }

            $favoriteItem->addObject($objects[$favoriteItem->getObjectType()][$favoriteItem->getObjectId()]);
        }

        return $favoriteItems;
     }

     public function addToFavorite(VSFavoriteEntity $favorite, $data = array()) {
         if(empty($data['object_type']) || empty($data['object_id'])) {
             throw new VSException(__METHOD__." - Object type and object id is empty");
         }

         if(!$this->_user instanceof VSUserEntity) {
             throw new VSException(__METHOD__." - Unauthorized user");
         }

         $data['favorite_id'] = $favorite->getId();
         if(empty($data['favorite_id'])) {
             throw new VSException(__METHOD__." - Favorite id is empty");
         }

         $itemId = parent::add($data);

         return $itemId;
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
         $this->_user = VSModel::getInstance()->load("User")->getLoggedIn();
     }
 }
