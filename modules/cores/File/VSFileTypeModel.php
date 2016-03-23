<?php
/**
 * Class VSHelperModel
 */

class VSFileTypeModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "file_types";
    protected $_primaryKey  = "file_types_id";
    protected $_fieldPrefix = "file_types_";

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

    public function getAll()
    {
        $list          = $this->get(array(), array(), 'ORDER BY file_types_order');
        $modelFileData = VSModel::getInstance()->load($this, 'VSFileDataModel');
        $data          = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        $listType = $modelFileData->getDataByItemIds(get_class($this), array_keys($data));

        foreach ($data as $k => $v) {
            if (isset($listType[$k])) {
                $data[$k]->listFiles = $listType[$k];
            }
        }

        return $data;
    }

    public function getIdByExt($ext)
    {
        if (empty($ext)) {
            return false;
        }

        $type = $this->first(array('file_types_id'), array('file_types_extension' => $ext));

        if (isset($type['file_types_id']) && !empty($type['file_types_id'])) {
            return $type['file_types_id'];
        }

        return false;
    }
}
