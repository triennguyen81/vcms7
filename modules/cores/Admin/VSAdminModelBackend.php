<?php
/**
 * Class VSAdminModel
 */

class VSAdminModelBackend extends VSModelBackend {
	protected $_tableName = TABLE_PREFIX . 'admin';
	protected $_primaryKey = 'admin_id';

	public function __construct() {
		parent::__construct();
		$this->entity = VSEntity::getInstance()->load($this, 'VSAdminEntity');
	}

	protected function _makeItem($data = array()) {
		$result = $this->entity->setId(1);

		return $result;
	}

	public function getAll() {
		$results = $this->all();
		foreach ($results as $key => $value) {
			$menuItem = $this->_makeItem($value);
		}

		return $this->results;
	}

}
