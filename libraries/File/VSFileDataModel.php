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

    private function __filterObjectType($objectType)
    {
        return preg_replace("/[^a-zA-Z0-9]+/", '', $objectType);
    }

    public function getData($objectType, $itemId)
    {
        $list = $this->get(
            array(
                $this->_primaryKey,
                $this->_fieldPrefix . 'files_id',
                $this->_fieldPrefix . 'order',
                $this->_fieldPrefix . 'representative',
            ),
            array(
                $this->_fieldPrefix . 'object_type' => $this->__filterObjectType($objectType),
                $this->_fieldPrefix . 'item_id'     => intval($itemId),
            )
        );
        $data = array();

        foreach ($list as $v) {
            $data[$v[$this->_fieldPrefix . 'files_id']] = array(
                $v[$this->_primaryKey] => clone $this->_entity->init($v),
            );
        }

        return $data;
    }

    public function getFileData($objectType, $itemId)
    {
        $list = $this->get(
            array(
                $this->_primaryKey,
                $this->_fieldPrefix . 'files_id',
                $this->_fieldPrefix . 'order',
                $this->_fieldPrefix . 'representative',
            ),
            array(
                $this->_fieldPrefix . 'object_type' => $objectType,
                $this->_fieldPrefix . 'item_id'     => $itemId,
            ),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC'
        );
        $objectTypeFile = VSFile::getInstance();
        $data           = array();

        foreach ($list as $k => $v) {
            $item                         = $objectTypeFile->getItem($v[$this->_fieldPrefix . 'files_id']);
            $data[$v[$this->_primaryKey]] = array(
                'file'           => $item,
                'order'          => $v[$this->_fieldPrefix . 'order'],
                'representative' => $v[$this->_fieldPrefix . 'representative'],
            );
        }

        return $data;
    }

    public function getFileIdByData($objectType, $itemId)
    {
        $list = $this->get(
            array($this->_fieldPrefix . 'files_id'),
            array(
                $this->_fieldPrefix . 'object_type' => $this->__filterObjectType($objectType),
                $this->_fieldPrefix . 'item_id'     => intval($itemId),
            )
        );
        $data = array();

        foreach ($list as $k => $v) {
            $data[] = $v[$this->_fieldPrefix . 'files_id'];
        }

        return $data;
    }

    public function getDataByItemIds($objectType, $listIds)
    {
        if (empty($objectType) || empty($listIds)) {
            return array();
        }

        $orList = array();
        foreach ($listIds as $v) {
            $orList[] = $this->_primaryKey . ' = ?';
        }

        $selectQuery = 'SELECT * FROM ' . $this->_tableName . ' WHERE '
        . $this->_fieldPrefix . 'object_type = ? '
        . 'AND (' . implode(' OR ', $orList) . ') '
        . 'ORDER BY ' . $this->_fieldPrefix . 'order DESC';

        array_unshift($listIds, $objectType);

        $list           = $this->query($selectQuery, $listIds);
        $listItemIds    = array();
        $objectTypeFile = VSFile::getInstance();

        foreach ($list as $k => $v) {
            $itemId = $v[$this->_fieldPrefix . 'item_id'];
            $fileId = $v[$this->_fieldPrefix . 'files_id'];

            $listItemIds[$itemId][$fileId] = $objectTypeFile->getItem($fileId);
        }

        return $listItemIds;
    }

    public function getFileIdRepresentative($objectType, $listItemId)
    {
        if (empty($objectType) || empty($listItemId)) {
            return array();
        }

        $objectType = $this->__filterObjectType($objectType);

        $orList = $bindParamList = $data = array();

        foreach ($listItemId as $v) {
            $orList[] = '(' . $this->_fieldPrefix . 'object_type = ? AND '
            . $this->_fieldPrefix . 'item_id = ? AND '
            . $this->_fieldPrefix . 'representative = ? )';

            $bindParamList[] = $objectType;
            $bindParamList[] = $v;
            $bindParamList[] = 2;
        }

        $selectQuery = 'SELECT ' . $this->_fieldPrefix . 'files_id,' . $this->_fieldPrefix . 'item_id FROM ' . $this->_tableName . ' WHERE ' . implode(' OR ', $orList);
        $list        = $this->query($selectQuery, $bindParamList);

        foreach ($list as $v) {
            $data[$v[$this->_fieldPrefix . 'item_id']] = $v[$this->_fieldPrefix . 'files_id'];
        }

        return $data;
    }

    public function addFileData($filesId, $objectType, $itemId, $order = 1, $representative = 1)
    {
        $data = array(
            $this->_fieldPrefix . 'files_id'       => intval($filesId),
            $this->_fieldPrefix . 'object_type'    => $this->__filterObjectType($objectType),
            $this->_fieldPrefix . 'item_id'        => intval($itemId),
            $this->_fieldPrefix . 'order'          => intval($order),
            $this->_fieldPrefix . 'representative' => intval($representative),
        );

        try {
            return $this->add($data);
        } catch (VSException $e) {
            return false;
        }
    }

    public function updateOrder($id, $order)
    {
        try {
            return $this->update(
                array($this->_fieldPrefix . 'order' => intval($order)),
                array($this->_primaryKey => $id)
            );
        } catch (VSException $e) {
            return false;
        }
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

    public function changeRepresentative($id)
    {
        $fileData = $this->getItem(intval($id));

        if (!$fileData) {
            throw new VSException('File đại diện không tồn tại', 'file_data_representative_not_exist');
        }

        $this->update(
            array(
                $this->_fieldPrefix . 'representative' => 1,
            ),
            array(
                $this->_fieldPrefix . 'object_type' => $fileData->getObjectType(),
                $this->_fieldPrefix . 'item_id'     => $fileData->getItemId(),
            )
        );

        $this->update(
            array(
                $this->_fieldPrefix . 'representative' => 2,
            ),
            array(
                $this->_primaryKey => $fileData->getId(),
            )
        );
    }
}
