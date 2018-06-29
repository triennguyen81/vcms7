<?php
/**
 * Class VSLocationAreaModel
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Locaiton 1.0
 */

require_once __DIR__ . DS . "Trait" . DS . "VSAreaModel" . PHP_EXT;

class VSLocationAreaModel extends VSBinaryTree
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'location_areas';
    protected $_primaryKey     = 'location_areas_id';
    protected $_fieldPrefix    = 'location_areas_';
    protected $_keyField       = 'key';

    protected $_tableLocationArea  = TABLE_PREFIX . 'locations_areas';
    protected $_locationAreaPrefix = 'locations_areas_';

    use VSLocationAreaModelTrait;

    public function getPathString(VSLocationAreaEntity $area) {
        $paths = $this->getPath($area->getId());
        $paths = array_reverse($paths);

        $pathAreas = [];
        foreach ($paths as $pathArea) {
            $pathAreas[] = $pathArea->getTitle();
        }

        $path = VSString::implode(', ', $pathAreas);

        return $path;
    }

    public function getItem($areaId = 0, $reload = false)
    {
        $area       = parent::getItem($areaId);
        $parentNode = $this->getNode($area->getParentId());
        $area->addParent($parentNode);

        return $area;
    }

    public function edit($areaId = 0, $data = array())
    {
        $parentId = intval($data['parent_id']);
        if (empty($parentId)) {
            throw new VSException(
                'Id danh mục cha rỗng', 'category_edit_parent_id_empty'
            );
        }

        $oldItem = $this->getNode($areaId);

        // Check if admin choose itself as parent category
        if ($oldItem->getId() == $parentId) {
            throw new VSException(
                'Không thể chọn khu vực đang chỉnh sửa là khu vực cha',
                'location_update_self_parent'
            );
        }

        // Check if parent id has changed
        if ($oldItem->getParentId() != $parentId) {
            $parent = $this->getNode($parentId);
            $result = $this->moveNodeAtIndex($oldItem, $parent);
        }

        $area = $this->getItem($areaId);
        $data['path'] = $this->getPathString($area);
        
        $this->updateNode($areaId, $data);
    }

    public function add($data = array())
    {
        // If parent id is empty, specify it as root
        $parentId = intval($data['parent_id']);
        if (empty($parentId)) {
            $parent   = $this->getRoot();
            $parentId = $parent->getId();
        }


        $area = $this->appendChild($parentId, $data);
        $path = $this->getPathString($area);
        $this->updateField($area->getId(), 'path', $path);

        return $area;
    }

      public function getAll($filters = array())
      {
          $sql = 'SELECT * FROM '.$this->_tableName.'
            ORDER BY '.$this->_fieldPrefix.'left';

          $limit = null;
          if(!empty($filters['limit'])) {
              $limit = intval($filters['limit']);
          }

          $data = $this->getPagingByCustomSQL($sql, $limit, true);

          $areas = $this->parseEntities($data);

          return $areas;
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
}
