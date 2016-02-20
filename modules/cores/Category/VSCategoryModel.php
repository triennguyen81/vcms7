<?php
/**
 * Class VSCategoryModel
 */

class VSCategoryModel extends VSBinaryTree
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories';
    protected $_primaryKey     = 'categories_id';
    protected $_fieldPrefix    = 'categories_';
    private $__data            = array();
    protected $_menuTree;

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

    public function getCategory($id = 0)
    {
        $id = intval($id);

        if (isset($this->__data[$id])) {
            return $this->__data[$id];
        }

        $data = $this->get(array(), array($this->_primaryKey => $id));
        if (empty($data)) {
            throw new VSException("Không tìm thấy Danh mục với id được cung cấp", 'categories_not_exist');
        }

        $item                         = clone $this->_entity->init(current($data));
        $this->__data[$item->getId()] = $item;

        return $item;
    }

    public function insertCategory($data = array())
    {
        $item = clone $this->_entity->init($data);

        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Danh mục", 'categories_insert_error');
        }

        $this->_entity->setId($id);

        return $id;
    }

    public function updateCategory($id = 0, $data = array())
    {
        $item = clone $this->_entity->init($data);
        $node = $this->_getNode($id);

        try
        {
            //s($item->getParentId() . $node->getParentId());exit;
            if ($item->getParentId() != $node->getParentId()) {
                $result = $this->_moveNodeAtIndex($id, $item->getParentId());
                if ($result === false) {
                    throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'categories_update_error');
                }
            }
            $result = $this->_updateNode($id, $item->getMappingData());
            if ($result === false) {
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'categories_update_error');
            }
        } catch (VSException $e) {
            throw $e;
        }

        return true;
    }

    public function deleteMenu($id = 0)
    {
        // Error deleting?
        if (!$this->_deleteNode($id)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu Danh mục", 'categories_delete_error');
        }

        unset($this->__data[$id]);

        return true;
    }

    public function setStatus($id = 0, $status = 0)
    {
        $item   = $this->getCategory($id);
        $result = $this->update(array($this->_fieldPrefix . 'status' => $status), array($this->_primaryKey => $item->getId()));

        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thay đổi tình trạng Danh mục", 'categories_update_status_error');
        }

        return true;
    }
}
