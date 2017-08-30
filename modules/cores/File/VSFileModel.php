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
		$updateQuery = 'UPDATE ' . $this->_dataTableName . ' SET ' . $this->_dataFieldPrefix . 'download=' . $this->_dataFieldPrefix . 'download+1' . ' WHERE ' . $this->_dataFieldPrefix . $this->_primaryKey . '=' . $id . ' AND ' . $this->_dataFieldPrefix . 'item_id=' . $articleId;
		$this->query($updateQuery);
		$selectQuery = 'SELECT ' . $this->_dataFieldPrefix . 'download' . ' FROM ' . $this->_dataTableName
		. ' WHERE ' . $this->_dataFieldPrefix . $this->_primaryKey . '=' . $id . ' AND ' . $this->_dataFieldPrefix . 'item_id = ' . $articleId;
		$list = $this->query($selectQuery);
		foreach ($list as $k => $v) {
			$data[$v[$this->_dataFieldPrefix . 'download']] = clone $this->_entity->init($v, "", $this->_dataFieldPrefix);
		}
		// ddd($update);
		return VSArray::keys($data);

	}
}