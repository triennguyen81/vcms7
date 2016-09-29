<?php
/**
 * Class VSCategoryObjectModel
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSCategoryObjectModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories_objects';
    protected $_primaryKey     = 'categories_objects_id';
    protected $_fieldPrefix    = 'categories_objects_';
    protected $_cTable         = TABLE_PREFIX . 'categories';
    protected $_cPrefix        = "categories_";

    public function addCategoriesToItems($items, $categories)
    {
        if (empty($items) || empty($categories)) {
            return;
        }

        $itemIds = array_keys($items);
        $sql     = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "item_id IN (" . implode(",", $itemIds) . ")" .
        " AND " . $this->_fieldPrefix . 'object_type=' . $this->doQuote(current($items)->getModuleName());

        $data = $this->query($sql);
        foreach ($data as $coData) {
            if (isset($categories[$coData[$this->_fieldPrefix . 'categories_id']])) {
                $category = $categories[$coData[$this->_fieldPrefix . 'categories_id']];
            }

            if (empty($category)) {
                continue;
            }

            $items[$coData[$this->_fieldPrefix . 'item_id']]->addParent($category);
        }
    }
    public function getAllByCateObj($object_type = "Product")
    {

        if (!$object_type) {
            return false;
        }

        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "object_type = '" . $object_type . "'";

        $data = $this->query($sql);

        foreach ($data as $k => $v) {
            $data['list'][$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }
        return $data['list'];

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
