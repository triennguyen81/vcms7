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

    public function getAll($cateId)
    {
        $list = $this->get(
            array(),
            array($this->_fieldPrefix . 'categories_id' => $cateId),
            'ORDER BY ' . $this->_fieldPrefix . 'name'
        );
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        return $data;
    }

    public function getByListIds($listIds)
    {
        if (empty($listIds)) {
            return array();
        }

        $orList = array();
        foreach ($listIds as $v) {
            $orList[] = $this->_primaryKey . ' = ?';
        }

        $selectQuery = 'SELECT * FROM ' . $this->_tableName . ' WHERE '
        . implode(' OR ', $orList) . ' ORDER BY ' . $this->_fieldPrefix . 'name';

        $list = $this->query($selectQuery, $listIds);
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        return $data;
    }

    public function getByData($model, $itemId)
    {
        $modelFileData = VSModel::getInstance()->load($this, 'VSFileDataModel');
        $listFileIds   = $modelFileData->getFileIdByData($model, $itemId);

        return $this->getByListIds($listFileIds);
    }

    public function getByExt($cateId, $listExts)
    {
        $orList = array();
        foreach ($listExts as $v) {
            $orList[] = $this->_fieldPrefix . "extension = ?";
        }

        $selectQuery = 'SELECT * FROM ' . $this->_tableName . ' WHERE '
        . $this->_fieldPrefix . 'categories_id = ? '
        . 'AND (' . implode(' OR ', $orList) . ') ' . 'ORDER BY ' . $this->_fieldPrefix . 'name';

        array_unshift($listExts, $cateId);

        $list = $this->query($selectQuery, $listExts);
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        return $data;
    }
}
