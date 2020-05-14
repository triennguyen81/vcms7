<?php
/**
 * Class VSCategoryObjectModel
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCategoryObjectModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories_objects';
    protected $_primaryKey     = 'categories_objects_id';
    protected $_fieldPrefix    = 'categories_objects_';

    public function getByCategory(VSCategoryEntity $category) {
        $data = $this->get([],[
            $this->_fieldPrefix.'category_id' => $category->getId()
        ]);

        if(empty($data)) return null;

        return $this->parseEntities($data);
    }

    public function getCategoryIdsByItem(VSEntity $object):array {
        $data = $this->get([ $this->_fieldPrefix.'category_id' ], [
            $this->_fieldPrefix.'object_type' => $object->getModuleName(),
            $this->_fieldPrefix.'object_id' => $object->getId()
        ]);

        $categoryIds = [];
        foreach($data as $row) {
            $categoryIds[] = $row[$this->_fieldPrefix.'category_id'];
        }

        return $categoryIds;
    }

    /**
     * Remove a specified category from an object.
     *
     * @param VSEntity|string $object
     * @param integer $objectId
     * @param integer $categoryId
     * @return void
     */
    public function removeFromItem($object, $objectId = 0, $categoryId = 0)
    {
        if (empty($object) || empty($objectId) || empty($categoryId)) {
            throw new VSException(__METHOD__ . ' - Object, item id or category id is empty');
        }

        $moduleName = VSModule::parseName($object);

        $result = $this->massDelete([
            $this->_fieldPrefix . 'object_type' => $moduleName,
            $this->_fieldPrefix . 'object_id'   => $objectId,
            $this->_fieldPrefix . 'category_id' => $categoryId,
        ]);

        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Remove category from item error');
        }

        return true;
    }

    /**
     * Remove all category links by specified objects
     * @param  array  $objects List objects
     * @return boolean         Return TRUE if success, otherwise FALSE
     */
    public function removeObjects($objects = [], $objectName = '')
    {
        if (empty($objects)) {
            return false;
        }

        $object = VSArray::current($objects);

        if (!$object instanceof VSEntity) {
            return false;
        }

        if(empty($objectName)) $objectName = $object->getModuleName();

        $sql = 'DELETE FROM ' . $this->_tableName . '
            WHERE '.$this->_fieldPrefix . 'object_type = ?
            AND ' . $this->_fieldPrefix . 'object_id IN (' . VSString::implode(',', VSArray::parseInt( VSArray::keys($objects))) . ')';

        return $this->query($sql, [$objectName]);
    }

    /**
     * Add multiple categories to an object.
     * @param $object (mixed) - object to add categories.
     * @param $objectId (int) - Id of item to add categories.
     * @param $categoryIds (array) - array of categories' id.
     * @return boolean.
     */
    public function addItems($categoryIds = [], $object = null, $objectId = 0)
    {
        // If categories' ids is empty, nothing to do next
        if (empty($categoryIds)) {
            return;
        }

        if (empty($object) || (is_string($object) && empty($objectId))) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        // Identify class name
        $moduleName = is_string($object)?$object:$object->getModuleName();
        // If module name is category, no thing to do next
        if ($moduleName == 'Category') {
            return;
        }

        $objectId = intval($objectId);
        if (!is_string($object)) {
            $objectId = $object->getId();
        }

        // Start building mass insert query
        $data = array(
            $this->_fieldPrefix . 'object_type' => $moduleName,
            $this->_fieldPrefix . 'object_id'   => $objectId,
        );

        $stringValues = [];
        $values       = [];
        foreach ($categoryIds as $id) {
            $data[$this->_fieldPrefix . 'category_id'] = intval($id);
            $values                                    = VSArray::merge(array_values($data), $values);
            $stringValues[]                            = '(?,?,?)';
        }

        $sql = 'INSERT INTO ' . $this->_tableName . ' (' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')';
        $sql .= ' VALUES ' . implode(',', $stringValues);

        $result = $this->query($sql, $values);
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết', 'category_add_object_error');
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

        $objectIds = VSArray::keys($items);
        $sql       = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'object_type = ' . $this->doQuote(current($items)->getModuleName()) . '
            AND ' . $this->_fieldPrefix . 'object_id IN (' . implode(',', VSArray::parseInt( $objectIds)) . ')' . '
            ORDER BY ' . $this->_fieldPrefix . 'category_id';

        $data = $this->query($sql);
        foreach ($data as $row) {
            $category = null;
            if (isset($categories[$row[$this->_fieldPrefix . 'category_id']])) {
                $category = $categories[$row[$this->_fieldPrefix . 'category_id']];
            }

            if (null == $category) {
                continue;
            }

            $items[$row[$this->_fieldPrefix . 'object_id']]->addParent($category);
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
