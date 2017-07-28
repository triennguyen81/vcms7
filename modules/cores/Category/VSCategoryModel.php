<?php
/**
 * Class VSCategoryModel
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Category 1.0
 */

require_once "Trait/VSModel.php";

class VSCategoryModel extends VSCategory
{
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'categories';
    protected $_primaryKey  = 'categories_id';
    protected $_fieldPrefix = 'categories_';
    protected $_keyField    = 'categories_key';
    protected $_coTable     = TABLE_PREFIX . 'categories_objects';
    protected $_coPrefix    = "categories_objects_";

    protected $_menuTree;
    protected $_rootModules      = array();
    protected $_moduleCategories = array();
    
    use VSCategoryModelTrait;

    public function getSize($id = null) {
        return $this->getSize($id);
    }

    /**
     * Load categories for an item.
     * @param  mixed  $object - Object to identify module name load categories.
     * @param  integer $itemId - Object id.
     * @return array - Loaded categories.
     */
    public function getByItem($object, $itemId = 0)
    {
        if (empty($itemId)) {
            return array();
        }
        // Identify module name
        $moduleName = VSModule::parseModuleName($object);
        // Build the query
        $sqlString = "SELECT c.* FROM " . $this->_coTable . " AS co " .
        "LEFT JOIN " . $this->_tableName . " AS c ON co." . $this->_coPrefix . "categories_id=c." . $this->_fieldPrefix . "id " .
        "WHERE co." . $this->_coPrefix . "object_type=? AND co." . $this->_coPrefix . "item_id=? " .
        "ORDER BY c." . $this->_fieldPrefix . "left";

        $data = $this->query($sqlString, array($moduleName, $itemId));

        $categories = $this->parseEntities($data);

        return $categories;
    }

    /**
     * Getting root categories of all modules
     * @return array - root module categories
     */
    public function getModuleRootCategories()
    {
        $rootId      = $this->getRoot();
        $childrenIds = $this->_getChildren($rootId);

        $categories = array();
        foreach ($childrenIds as $id) {
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    public function getChildren($parentId = 0)
    {
        $childrenIds = $this->_getChildren($parentId);

        $categories = array();
        foreach ($childrenIds as $id) {
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    public function getAll()
    {
        try {
            $rootId = $this->getRoot();
            $levels = $this->getLevels($rootId);
        } catch (VSException $e) {return array();}

        $categories = array();
        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level - 1);
            $categories[$id] = $node;
        }

        return $categories;
    }

    private function __saveAttribute($itemId = 0, $data = array())
    {
        if(empty($data['attribute_group_select'])
        || !VSModule::checkInstall('Attribute')
        || !VSSetting::s(VSRequest::vs(2) . '_allow_select_attribute', 1)) {
            return;
        }

        $item = $this->getItem($itemId);

        $attributeGroupId    = $data['attribute_group_select'];
        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        // Link product to group
        $attributeGroupModel->addObject($attributeGroupId, $item);
        // Get attributes of selected group
        $attributes      = $attributeModel->getByGroupId($attributeGroupId);
        $attributeValues = array();

        foreach ($attributes as $attribute) {
            if (!isset($data['attribute_' . $attribute->getId()])) {
                continue;
            }

            $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
        }

        $attributeModel->addObjectValues($item, null, $attributeValues);
    }

    public function add($data = array(), $addPath = true)
    {
        $item = clone $this->_entity->init($data,$this->_fieldPrefix);
        // Begin transaction
        $this->start();
        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            $this->back(); // Rollback
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Danh mục", 'category_insert_error');
        }

        $this->_entity->setId($id);
        $this->__saveAttribute($id, $data);

        if ($addPath) {
            VSModel::getInstance()->load('Path')->addPath($this->_entity);
        }

        // Commit transaction
        $this->end();
        return $id;
    }

    public function edit($id = 0, $data = array())
    {
        $oldItem = $this->_getNode($id);
        $item    = $this->_entity->init($data,$this->_fieldPrefix);

        // Check if admin choose itself as parent category
        if ($oldItem->getId() == $item->getParentId()) {
            throw new VSException(
                "Không thể chọn danh mục đang chỉnh sửa là danh mục cha",
                'category_update_self_parent'
            );
        }

        // Begin transaction
        $this->start();
        // Check if parent id has changed
        if ($oldItem->getParentId() != $item->getParentId()) {
            $result = $this->moveNodeAtIndex($id, $item->getParentId());
            if ($result === false) {
                $this->back();
                throw new VSException("Có lỗi xảy ra trong quá trình chuyển vị trí danh mục", 'category_update_move_error');
            }
        }

        $result = $this->moveNodeAtIndex($id, $item->getMappingData());
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'category_update_error');
        }

        $this->__saveAttribute($id,$data);

        $this->end();
        VSModel::getInstance()->load('Path')->editPath($oldItem, $this->_entity);

        return true;
    }

    public function remove($id = 0)
    {
        $this->start();
        try {
            $this->_deleteNode($id);
            unset($this->_items[$id]);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        $this->end();
        return true;
    }

    /**
     * Move a node as nth child of another node.
     * @param $nodeId int - Id of node to move.
     * @param $parentId int - Id of new parent node.
     * @param $index int - new child position between his siblings (0 is first).
     * Negative indexes are allowed (-1 is the position before the last sibling).
     * @return boolean - TRUE if successful, neither is FALSE
     */
    public function move($nodeId = 0, $parentId = 0, $index = 0)
    {
        if (empty($nodeId) || empty($parentId)) {
            throw new VSException(__METHOD__ . " - Node id and parent id cannot be empty");
        }

        return $this->moveNodeAtIndex($nodeId, $parentId, $index);
    }

    public function reset($moduleName = '')
    {
        if (empty($moduleName)) {
            throw new VSException(__METHOD__ . " - Could not identify module name or it's empty");
        }

        $rootCategory = $this->getModuleRootCategory($moduleName);
        $this->_resetTree($rootCategory->getId());
    }
}
