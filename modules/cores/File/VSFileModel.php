<?php
/**
 * Class VSFileModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2017 VCMS Group
 * @version 1.0
 */

class VSFileModel extends VSFile {

	public function countDownload($id = "", $articleId = "") {
		if (empty($id) || empty($articleId)) {
			throw new VSException("ID File  hoặc ID Item không tồn tại", 'id_file_empty');
		}

		$selectQuery = 'SELECT ' . $this->_dataFieldPrefix . 'download' . ' FROM ' . $this->_dataTableName
		. ' WHERE ' . $this->_dataFieldPrefix . $this->_primaryKey . '=' . $id . ' AND ' . $this->_dataFieldPrefix . 'item_id = ' . $articleId;
		$list = $this->query($selectQuery);
		foreach ($list as $k => $v) {
			$data[$v[$this->_dataFieldPrefix . 'download']] = clone $this->_entity->init($v, "", $this->_dataFieldPrefix);
		}
		$add = "1";
		// Update data to table file_data
		$updateFileData = 'UPDATE ' . $this->_dataTableName . ' SET ' . $this->_dataFieldPrefix . 'download=' . $this->_dataFieldPrefix . 'download+' . '? WHERE ' . $this->_dataFieldPrefix . $this->_primaryKey . '= ? AND ' . $this->_dataFieldPrefix . 'item_id=?';
		$this->query($updateFileData, array($add, $id, $articleId));
		// update data to table Files
		$updateFiles = 'UPDATE ' . $this->_tableName . ' SET ' . $this->_fieldPrefix . 'download=' . $this->_fieldPrefix . 'download+' . '? WHERE ' . $this->_primaryKey . '= ?';
		$this->query($updateFiles, array($add, $id));
		// ddd($updateFiles);
		return VSArray::keys($data);

	}
}