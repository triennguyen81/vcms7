<?php
/**
 * Class VSCategoryDataModel
 */

class VSCategoryDataModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'category_data';
    protected $_primaryKey     = 'category_data_id';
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
        $data = $this->get(array(), array($this->_fieldPrefix . 'categories_id' => $categoryId));
        if (empty($data)) {
            return false;
        }

        $item = clone $this->_entity->init(current($data));

        return $item;
    }

    public function add($categoryId = 0, $data = array())
    {
        ddd($categoryId, $data);
        $arr = array(
            'category_data_categories_id' => $categoryId,
            'category_data_content'       => $data['category_data_content'],
            /*'category_data_image'             => $data['category_data_image'],
        'category_data_image_title'       => $data['category_data_image_title'],
        'category_data_image_description' => $data['category_data_image_description'],*/
        );

        $id = parent::add($arr);

        return $id;
    }

    public function edit($id = 0, $data = array())
    {
        $arr = array(
            'category_data_content'           => $data['category_data_content'],
            'category_data_image'             => $data['category_data_image'],
            'category_data_image_title'       => $data['category_data_image_title'],
            'category_data_image_description' => $data['category_data_image_description'],
        );

        return parent::edit($id, $arr);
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
