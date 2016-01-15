<?php
/**
 * Class VSAdminEntity
 */

class VSAdminEntity extends VSEntity {
	private $__dataMapping = null;

	public function __construct() {
		if (VS_ADMIN) {
			$this->__lang = VSLanguageBackend::getInstance();
		} else {
			$this->__lang = VSLanguagePublic::getInstance();
		}

	}

	/**
	 * Get mapping data to insert or update to database.
	 * Object should be set all properties if you want to map all data
	 * @return array of data and columns from table schema
	 */
	public function getMappingData() {
		$this->__dataMapping = array();

		if ($this->Id) {
			$this->__dataMapping['admin_id'] = $this->getId();
		}

		if ($this->Email) {
			$this->__dataMapping['admin_email'] = $this->getEmail();
		}

		if ($this->Password) {
			$this->__dataMapping['admin_password'] = $this->getPassword();
		}

		if ($this->FirstName) {
			$this->__dataMapping['admin_first_name'] = $this->getFirstName();
		}

		$this->__dataMapping['admin_status'] = $this->getStatus();

		return $this->__dataMapping;
	}

}