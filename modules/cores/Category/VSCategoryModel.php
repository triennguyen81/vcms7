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

require_once 'Trait/VSModel.php';

class VSCategoryModel extends VSCategory
{
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'categories';
    protected $_primaryKey  = 'categories_id';
    protected $_fieldPrefix = 'categories_';
    protected $_keyField    = 'key';
    protected $_tableCategoryObject     = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix    = 'categories_objects_';

    protected $_menuTree;
    protected $_rootModules      = array();
    protected $_moduleCategories = array();

    use VSCategoryModelTrait;

    /**
     * Check if category have no linked object.
     * @param  VSCategoryEntity $category
     * @return boolean
     */
    public function isEmpty(VSCategoryEntity $category) {
        $modelObject = VSModel::getInstance()->load($this, 'Object');

        $result = $modelObject->count($this->_categoryObjectPrefix.'categories_id='.$category->getId());

        return $result > 0;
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
        $moduleName = VSModule::parseName($object);
        // Build the query
        $sqlString = 'SELECT c.* FROM ' . $this->_tableCategoryObject . ' AS co ' .
        'LEFT JOIN ' . $this->_tableName . ' AS c ON co.' . $this->_categoryObjectPrefix . 'categories_id=c.' . $this->_fieldPrefix . 'id ' .
        'WHERE co.' . $this->_categoryObjectPrefix . 'object_type=? AND co.' . $this->_categoryObjectPrefix . 'item_id=? ' .
        'ORDER BY c.' . $this->_fieldPrefix . 'left';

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
        $root      = $this->getRoot();
        return $this->getChildren($root->getId());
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
        $category = $this->appendChild($item->getParentId(), $item->getMappingData());
        $this->__saveAttribute($category->getId(), $data);
        if ($addPath) {
            VSModel::getInstance()->load('Path')->addPath($category);
        }

        // Commit transaction
        $this->end();
        return $category;
    }

    public function edit($id = 0, $data = array())
    {
        $oldItem = $this->getNode($id);
        $item    = clone $this->_entity->init($data,$this->_fieldPrefix);

        // Check if admin choose itself as parent category
        if ($oldItem->getId() == $item->getParentId()) {
            throw new VSException(
                'Không thể chọn danh mục đang chỉnh sửa là danh mục cha',
                'category_update_self_parent'
            );
        }

        // Begin transaction
        $this->start();
        // Check if parent id has changed
        if ($oldItem->getParentId() != $item->getParentId()) {
            $parentNode = $this->getNode($item->getParentId());
            $result = $this->moveNodeAtIndex($oldItem, $parentNode);
            if ($result === false) {
                $this->back();
                throw new VSException('Có lỗi xảy ra trong quá trình chuyển vị trí danh mục', 'category_update_move_error');
            }
        }

        $result = $this->updateNode($id, $item->getMappingData());
        if ($result === false) {
            $this->back();
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục', 'category_update_error');
        }

        $this->__saveAttribute($id,$data);

        $this->end();
        VSModel::getInstance()->load('Path')->editPath($oldItem, $item);

        return true;
    }

    // public function remove($id = 0)
    // {
    //     $this->start();
    //     try {
    //         $this->deleteNode($id);
    //         unset($this->_items[$id]);
    //     } catch (VSException $e) {
    //         $this->back();
    //         throw $e;
    //     }
    //
    //     $this->end();
    //     return true;
    // }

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
            throw new VSException(__METHOD__ . ' - Node id and parent id cannot be empty');
        }

        $node = $this->getNode($nodeId);
        $parentNode = $this->getNode($parentId);

        return $this->moveNodeAtIndex($node, $parentNode, $index);
    }

    public function reset()
    {
        return $this->resetTree();
    }
}
