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

    /**
     * Load categories for list of objects.
     * @param  array $items - List of objects to load their categories.
     * @param  array $categories - List of categories to map to item.
     */
    public function loadCategoriesForItems($items, $categories)
    {
        if (empty($items) || empty($categories)) {
            return;
        }

        $itemIds = VSArray::keys($items);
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
