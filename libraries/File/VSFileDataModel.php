<?php
/**
 * Class VSFileDataModel
 */

class VSFileDataModel extends VSModelBackend
{
    protected $_tableName      = TABLE_PREFIX . "file_data";
    protected $_primaryKey     = "file_data_id";
    protected $_fieldPrefix    = "file_data_";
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

    public function getFileData($model, $id)
    {
        $list = $this->get(
            array(
                $this->_primaryKey,
                $this->_fieldPrefix . 'files_id',
                $this->_fieldPrefix . 'order',
                $this->_fieldPrefix . 'representative',
            ),
            array(
                $this->_fieldPrefix . 'object_type' => $model,
                $this->_fieldPrefix . 'item_id'     => $id,
            ),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC'
        );
        $modelFile = VSFile::getInstance();
        $data      = array();

        foreach ($list as $k => $v) {
            $item                         = $modelFile->getItem($v[$this->_fieldPrefix . 'files_id']);
            $data[$v[$this->_primaryKey]] = array(
                'file'           => $item,
                'order'          => $v[$this->_fieldPrefix . 'order'],
                'representative' => $v[$this->_fieldPrefix . 'representative'],
            );
        }

        return $data;
    }

    public function getFileIdByData($model, $id)
    {
        $list = $this->get(
            array($this->_primaryKey, $this->_fieldPrefix . 'files_id', $this->_fieldPrefix . 'order'),
            array(
                $this->_fieldPrefix . 'object_type' => $model,
                $this->_fieldPrefix . 'item_id'     => $id,
            )
        );
        $data = array();

        foreach ($list as $k => $v) {
            $data[] = $this->_fieldPrefix . 'files_id';
        }

        return $data;
    }

    public function getDataByItemIds($model, $listIds)
    {
        if (empty($model) || empty($listIds)) {
            return array();
        }

        $orList = array();
        foreach ($listIds as $v) {
            $orList[] = $this->_primaryKey . ' = ?';
        }

        $selectQuery = 'SELECT * FROM ' . $this->_tableName . ' WHERE '
        . $this->_fieldPrefix . 'object_type = ? '
        . 'AND (' . implode(' OR ', $orList) . ')';

        array_unshift($listIds, $model);

        $list        = $this->query($selectQuery, $listIds);
        $listItemIds = array();
        $modelFile   = VSFile::getInstance();

        foreach ($list as $k => $v) {
            $itemId = $v[$this->_fieldPrefix . 'item_id'];
            $fileId = $v[$this->_fieldPrefix . 'files_id'];

            $listItemIds[$itemId][$fileId] = $modelFile->getItem($fileId);
        }

        return $listItemIds;
    }

    public function addFileData($filesId, $objectType, $itemId)
    {
        $data = array(
            $this->_fieldPrefix . 'files_id'    => $filesId,
            $this->_fieldPrefix . 'object_type' => $objectType,
            $this->_fieldPrefix . 'item_id'     => $itemId,
        );
        return $this->add($data);
    }

    public function deleteFileData($filesId, $objectType, $itemId)
    {
        $arrWhere = array(
            $this->_fieldPrefix . 'files_id'    => $filesId,
            $this->_fieldPrefix . 'object_type' => $objectType,
            $this->_fieldPrefix . 'item_id'     => $itemId,
        );

        return $this->massDelete($arrWhere);
    }

    public function changeRepresentative($id, $model, $itemId)
    {
        $this->update(
            array(
                $this->_fieldPrefix . 'representative' => 1,
            ),
            array(
                $this->_fieldPrefix . 'object_type' => $model,
                $this->_fieldPrefix . 'item_id'     => $itemId,
            )
        );

        $this->update(
            array(
                $this->_fieldPrefix . 'representative' => 2,
            ),
            array(
                $this->_primaryKey => $id,
            )
        );
    }
}
