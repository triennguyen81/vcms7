<?php
/**
 * Class VSHelperModel
 */

class VSFileType extends VSModelBackend
{
    protected $_tableName      = TABLE_PREFIX . "file_types";
    protected $_primaryKey     = "file_types_id";
    protected $_fieldPrefix    = "file_types_";
    private static $__instance = null;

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
        $list = $this->get(array(), array(), 'ORDER BY file_types_order');
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
    }

    public function getAllIcon()
    {
        $list = $this->get(
            array(
                $this->_primaryKey,
                $this->_fieldPrefix . 'extension',
                $this->_fieldPrefix . 'icon',
            ), array(), 'ORDER BY file_types_order'
        );
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_fieldPrefix . 'extension']] = clone $this->_entity->init($v);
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
