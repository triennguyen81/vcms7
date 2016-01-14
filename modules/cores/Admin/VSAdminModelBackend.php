<?php
/**
 * Class VSAdminModel
 */

class VSAdminModelBackend extends VSModelBackend {
	protected $_tableName = TABLE_PREFIX . 'admin';
	protected $_primaryKey = 'admin_id';
	protected $_data = array();

	public function __construct() {
		parent::__construct();
		$this->entity = VSEntity::getInstance()->load($this, 'VSAdminEntity');
	}

	protected function _makeItem($data = array()) {
		$this->entity->setId($data['admin_id']);

		return $this->entity;
	}

	public function getAll() {
		$results = $this->all();
		foreach ($results as $key => $value) {
			$item = $this->_makeItem($value);
			$this->_data[$item->getId()] = $item;
		}

		return $this->_data;
	}

}
