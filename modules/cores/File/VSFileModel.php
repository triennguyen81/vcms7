<?php
/**
 * Class VSFileModel
 */

class VSFileModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "files";
    protected $_primaryKey  = "files_id";
    protected $_fieldPrefix = "files_";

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

    public function getAll($cateId = 0)
    {
        $list = $this->get(array(), array('files_categories_id' => $cateId), 'ORDER BY files_name');
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        return $data;
    }
}
