<?php
/**
 * Class VSFileDataModel
 */

class VSFileDataModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "file_data";
    protected $_primaryKey  = "file_data_id";
    protected $_fieldPrefix = "file_data_";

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

    public function getFileData($id, $model)
    {
        $list = $this->get(
            array($this->_fieldPrefix . 'files_id'),
            array(
                $this->_fieldPrefix . 'object_type' => $model,
                $this->_fieldPrefix . 'item_id'     => $id,
            )
        );
        $data = array();

        foreach ($list as $k => $v) {
            $data[] = $v[$this->_fieldPrefix . 'files_id'];
        }

        return $data;
    }
}
