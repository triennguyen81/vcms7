<?php
/**
 * Class VSArticleCategoryModel
 */

class VSArticleCategoryModel extends VSBinaryTree
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories';
    protected $_primaryKey     = 'categories_id';
    protected $_fieldPrefix    = 'categories_';
    private $__data            = array();
    private $__key             = "article";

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
        self::_setPrimaryKey($this->_primaryKey);
        self::_setKeyField($this->_fieldPrefix . "key");
        self::_setFieldPrefix($this->_fieldPrefix);

        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getTree()
    {
        $this->_menuTree = $this->_getTree();
        return $this->_menuTree;
    }

    public function getLevels()
    {
        return $this->_getLevels();
    }

    public function insertArticleCategory($data = array())
    {
        $id = $this->add($data);

        return $id;
    }

    public function updateArticleCategory($id = 0, $data = array())
    {
        return $this->edit($id, $data);
    }

    public function deleteArticleCategory($id = 0)
    {
        // Error deleting?
        if (!$this->delete($id)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu Danh mục", 'categories_delete_error');
        }

        unset($this->__data[$id]);

        return true;
    }
}
