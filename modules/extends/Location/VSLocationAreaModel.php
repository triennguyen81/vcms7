<?php
/**
 * Class VSLocationAreaModel
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Locaiton 1.0
 */

 class VSLocationAreaModel extends VSBinaryTree {
      private static $__instance = null;
      protected $_tableName      = TABLE_PREFIX . 'location_areas';
      protected $_primaryKey     = 'location_areas_id';
      protected $_fieldPrefix    = 'location_areas_';
      protected $_keyField       = 'location_areas_key';

      protected $_tableLocationArea = TABLE_PREFIX.'locations_areas';
      protected $_locationAreaPrefix = 'locations_areas_';

      public function getByLocation(VSEntity $location) {
          $sql = "SELECT a.* FROM ".$this->_tableName." a
            LEFT JOIN ".$this->_tableLocationArea." la
            ON la.".$this->_locationAreaPrefix."area_id=a.".$this->_primaryKey."
            WHERE la.".$this->_locationAreaPrefix."location_id=".$location->getId();
          $data = $this->query($sql);

          return $this->parseEntities($data);
      }

      public function getItem($areaId = 0, $reload = false) {
          $area = parent::getItem($areaId);
          $parentNode = $this->getNode($area->getParentId());
          $area->addParent($parentNode);

          return $area;
      }

      public function edit($areaId = 0, $data = array()) {
          $oldItem = $this->getNode($areaId);
          $item = $this->parseEntity($data, $this->_fieldPrefix);

          // Check if admin choose itself as parent category
          if ($oldItem->getId() == $item->getParentId()) {
              throw new VSException(
                  "Không thể chọn danh mục đang chỉnh sửa là danh mục cha",
                  'category_update_self_parent'
              );
          }

          $parentNode = $this->getNode($item->getParentId());
          // Begin transaction
          $this->start();
          // Check if parent id has changed
          if ($oldItem->getParentId() != $item->getParentId()) {
              $result = $this->moveNodeAtIndex($oldItem, $parentNode);
              if ($result === false) {
                  $this->back();
                  throw new VSException("Có lỗi xảy ra trong quá trình chuyển vị trí danh mục", 'category_update_move_error');
              }
          }

          $result = $this->update($item->getMappingData(), array(
              $this->_primaryKey => $areaId
          ));
          if ($result === false) {
              $this->back();
              throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'category_update_error');
          }


          $this->end();

          return true;
      }

      public function add($data = array()) {
          // If parent id is empty, specify it as root
          $area = clone $this->_entity->init($data, $this->_fieldPrefix);
          $parentId = intval($data['parent_id']);
          if(empty($parentId)) {
              $parent = $this->getRoot();
              $parentId = $parent->getId();
          }

          // Begin transaction
          $this->start();
          $areaId = $this->appendChild($parentId, $area->getMappingData());

          if (!$areaId) {
              $this->back(); // Rollback
              throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu khu vực", 'area_insert_error');
          }

          // Commit transaction
          $this->end();
          $area->setId($areaId);

          return $area;
      }

    //   public function getAll()
    //   {
    //       $rootId      = $this->getRoot();
    //       $rootArea = $this->_items[$rootId];
      //
    //       $childrenIds = $this->_getChildren($rootId);
      //
    //       $areas = array($rootId => $rootArea);
    //       foreach ($childrenIds as $id) {
    //           $areas[$id] = $this->_items[$id];
    //       }
      //
    //       return $areas;
    //   }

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
 }
