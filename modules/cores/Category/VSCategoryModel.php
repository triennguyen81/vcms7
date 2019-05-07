<?php
/**
 * Class VSCategoryModel
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Category 1.0
 */

require_once 'Trait/VSModel.php';

class VSCategoryModel extends VSCategory
{
    private static $__instance = null;

    // Schema config
    protected $_tableName            = TABLE_PREFIX . 'categories';
    protected $_primaryKey           = 'categories_id';
    protected $_fieldPrefix          = 'categories_';
    protected $_keyField             = 'key';
    protected $_tableCategoryObject  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategoryObject = 'categories_objects_';

    protected $_menuTree;
    protected $_rootModules      = array();
    protected $_moduleCategories = array();

    use VSCategoryModelTrait;

    /**
     * Get module by it's key
     * @param  string $key
     * @return array
     */
    public function getByKey($key = '') {
        $data = $this->get([], [
            $this->_fieldPrefix.'key' => $key
        ]);

        if(empty($data)) return null;

        return $this->parseEntities($data);
    }

    /**
     * Check if category have no linked object.
     * @param  VSCategoryEntity $category
     * @return boolean
     */
    public function isEmpty(VSCategoryEntity $category)
    {
        $modelObject = VSModel::load($this, 'Object');

        $result = $modelObject->count($this->_prefixCategoryObject . 'category_id=' . $category->getId());

        return $result > 0;
    }

    /**
     * Load categories for an item.
     * @param  mixed  $object - Object to identify module name load categories.
     * @param  integer $itemId - Object id.
     * @return array - Loaded categories.
     */
    public function getByItem(VSEntity $object)
    {
        // Identify module name
        $moduleName = $object->getModuleName();
        // Build the query
        $sql = 'SELECT c.* FROM ' . $this->_tableCategoryObject . ' co
            LEFT JOIN ' . $this->_tableName . ' c
                ON co.' . $this->_prefixCategoryObject . 'category_id = c.' . $this->_fieldPrefix . 'id
            WHERE co.' . $this->_prefixCategoryObject . 'object_type = ' . $this->doQuote($moduleName) . '
                AND co.' . $this->_prefixCategoryObject . 'object_id = ' . $object->getId() . '
            ORDER BY c.' . $this->_fieldPrefix . 'left';
        $data = $this->query($sql);

        $categories = $this->parseEntities($data);

        return $categories;
    }

    /**
     * Getting root categories of all modules
     * @return array - root module categories
     */
    public function getModuleRootCategories()
    {
        $root = $this->getRoot();
        return $this->getChildren($root->getId());
    }

    public function getAll()
    {
        try {
            $rootId = $this->getRoot();
            $levels = $this->getLevels($rootId);
        } catch (VSException $e) {return array();}

        $categories = array();
        foreach ($levels as $categoryId => $level) {
            $node = $this->_items[$categoryId];
            $node->setLevel($level - 1);
            $categories[$categoryId] = $node;
        }

        return $categories;
    }

    private function __saveAttribute($itemId = 0, $data = array())
    {
        if (empty($data['attribute_group_select'])
            || !VSModule::checkInstall('Attribute')
            || !VSSetting::s(VSRequest::vs(2) . '_allow_select_attribute', 1)) {
            return;
        }

        $item = $this->getItem($itemId);

        $attributeGroupId    = $data['attribute_group_select'];
        $attributeModel      = VSModel::load('Attribute');
        $attributeGroupModel = VSModel::load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::load($attributeModel, 'AttributeItem');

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
        // If parent id is empty
        if (empty($data['parent_id'])) {
            throw new VSException(__METHOD__ . ' - Parent id is empty');
        }

        // Begin transaction
        $category = $this->appendChild($data['parent_id'], $data);

        if (!empty($data['files'])) {
            $modelFile = VSModel::load('File');
            $modelFile->addData($category, $data['files']);
        }

        $this->__saveAttribute($category->getId(), $data);

        return $category;
    }

    /**
     * Edit a category.
     * @param  integer $categoryId
     * @param  array   $data [description]
     * @return VSCategoryEntity
     */
    public function edit($categoryId = 0, $data = array())
    {
        $parentId = intval($data['parent_id']);
        if (empty($parentId)) {
            throw new VSException(
                'Id danh mục cha rỗng', 'category_edit_parent_id_empty'
            );
        }

        $oldItem = $this->getNode($categoryId);

        // Check if admin choose itself as parent category
        if ($oldItem->getId() == $parentId) {
            throw new VSException(
                'Không thể chọn danh mục đang chỉnh sửa là danh mục cha',
                'category_update_self_parent'
            );
        }

        // Check if parent id has changed
        if ($oldItem->getParentId() != $parentId) {
            $parent = $this->getNode($parentId);
            $result = $this->moveNodeAtIndex($oldItem, $parent);
        }

        $category = $this->updateNode($categoryId, $data);
        // Set parent id to build slug
        $category->setParentId($parentId);
        /*if (!empty($data['files'])) {
            $modelFile = VSModel::load('File');
            $modelFile->addData($category, $data['files']);
        }*/

        // $this->__saveAttribute($categoryId, $data);
        VSModel::load('Path')->editPath($oldItem, $category);

        return $category;
    }

    // public function remove($categoryId = 0)
    // {
    //     $this->start();
    //     try {
    //         $this->deleteNode($categoryId);
    //         unset($this->_items[$categoryId]);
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

        $node       = $this->getNode($nodeId);
        $parentNode = $this->getNode($parentId);

        return $this->moveNodeAtIndex($node, $parentNode, $index);
    }

    public function reset()
    {
        return $this->resetTree();
    }
}
