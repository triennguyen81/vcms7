<?php
/**
 * Class VSCategoryDataModel
 */

class VSCategoryDataModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'category_data';
    protected $_fieldPrefix    = 'category_data_';
    private $__data            = array();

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

    public function getAll($active = false)
    {
        $condition = array();
        if ($active) {
            $condition = array($this->_fieldPrefix . 'status' => 1);
        }

        $data = $this->get(array(), $condition, "ORDER BY " . $this->_primaryKey);
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
    }

    public function getCategoryData($categoryId = 0)
    {
        if (empty($categoryId)) {
            return false;
        }

        if (is_array($categoryId)) {
            $arrCategory = array_filter($categoryId, function ($val) {
                return intval($val);
            });
            $sql = 'SELECT * FROM ' . $this->_tableName . ' ' .
            'WHERE ' . $this->_fieldPrefix . 'categories_id IN (' . implode(',', $arrCategory) . ')';
            $data = $this->query($sql);
        } else {
            $data = $this->get(array(), array($this->_fieldPrefix . 'categories_id' => $categoryId));
        }

        if (empty($data)) {
            return false;
        }

        if (is_array($categoryId)) {
            $list = array();

            foreach ($data as $value) {
                $list[$value[$this->_fieldPrefix . 'categories_id']] = clone $this->_entity->init($value);
            }

            return $list;
        } else {
            return clone $this->_entity->init(current($data));
        }
    }

    public function add($categoryId = 0, $data = array())
    {
        $arr = array(
            'category_data_categories_id' => $categoryId,
            'category_data_content'       => $data['category_data_content'],
        );
        // ddd($arr);
        $insertSql = 'INSERT INTO `' . $this->_tableName . '` (' .
        implode(',', array_keys($arr)) . ') VALUES (?,?);';

        try {
            $this->query($insertSql, array_values($arr));
        } catch (VSException $e) {
            VSDebug::logError("Add category data error: $e");
        }
    }

    public function edit($id = 0, $data = array())
    {
        $arr = array($data['category_data_content'], $id);

        $updateSql = 'UPDATE `' . $this->_tableName . '` ' .
            'SET `category_data_content`=? ' .
            'WHERE `category_data_categories_id`=?';

        try {
            $this->query($updateSql, $arr);
        } catch (VSException $e) {
            VSDebug::logError("Add category data error: $e");
        }
    }

    public function removeCategoryData($categoryId = 0)
    {
        // Error deleting?
        $result = $this->massDelete(array($this->_fieldPrefix . 'categories_id' => $categoryId));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu Danh mục", 'category_data_delete_error');
        }

        return true;
    }
}
