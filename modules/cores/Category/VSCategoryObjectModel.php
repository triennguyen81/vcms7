<?php
/**
 * Class VSCategoryObjectModel
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCategoryObjectModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories_objects';
    protected $_primaryKey     = 'categories_objects_id';
    protected $_fieldPrefix    = 'categories_objects_';

    public function removeFromItem($object, $itemId = 0, $categoryId = 0) {
        if(empty($object) || empty($itemId) || empty($categoryId)) {
            throw new VSException(__METHOD__." - Object, item id or category id is empty");
        }

        $moduleName = VSModule::parseModuleName($object);

        $result = $this->massDelete(array(
            $this->_fieldPrefix.'object_type' => $moduleName,
            $this->_fieldPrefix.'item_id' => $itemId,
            $this->_fieldPrefix.'categories_id' => $categoryId
        ));

        if($result===false) {
            throw new VSException(__METHOD__." - Remove category from item error");
        }

        return true;
    }
    /**
     * Add multiple categories to an object.
     * @param $object (mixed) - object to add categories.
     * @param $itemId (int) - Id of item to add categories.
     * @param $categoryIds (array) - array of categories' id.
     * @return boolean.
     */
    public function addToItems($object, $itemId = 0, $categoryIds = array())
    {
        if (empty($itemId)) {
            throw new VSException(__METHOD__ . " - Item id cannot be empty to add categories");
        }
        // Identify class name
        $moduleName = VSModule::parseModuleName($object);
        // If module name is category, no thing to do next
        if ($moduleName == 'Category') {
            return;
        }

        $itemId = intval($itemId);

        // If categories' ids is empty, nothing to do next
        if (empty($categoryIds)) {
            return;
        }
        // Start building mass insert query
        $data = array(
            $this->_fieldPrefix . 'object_type' => $moduleName,
            $this->_fieldPrefix . 'item_id'     => $itemId,
        );

        $vlString = array();
        $values   = array();
        foreach ($categoryIds as $id) {
            $data[$this->_fieldPrefix . 'categories_id'] = intval($id);
            $values                                   = array_merge(array_values($data), $values);
            $vlString[]                               = "(?,?,?)";
        }

        $sqlString = "INSERT INTO " . $this->_tableName . " (" . VSDatabase::getColumnString('', VSArray::keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);

        $result = $this->query($sqlString, $values);
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'category_add_object_error');
        }

        return true;
    }

    /**
     * Load categories for list of objects.
     * @param  array $items - List of objects to load their categories.
     * @param  array $categories - List of categories to map to item.
     */
    public function mapItems($items, $categories)
    {
        if (empty($items) || empty($categories)) {
            return;
        }

        $itemIds = VSArray::keys($items);
        $sql     = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "item_id IN (" . implode(",", $itemIds) . ")" .
        " AND " . $this->_fieldPrefix . 'object_type=' . $this->doQuote(current($items)->getModuleName()).
        " ORDER BY ".$this->_fieldPrefix."categories_id";

        $data = $this->query($sql);
        foreach ($data as $row) {
            if (isset($categories[$row[$this->_fieldPrefix . 'categories_id']])) {
                $category = $categories[$row[$this->_fieldPrefix . 'categories_id']];
            }

            if (empty($category)) {
                continue;
            }

            $items[$row[$this->_fieldPrefix . 'item_id']]->addParent($category);
        }
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

}
