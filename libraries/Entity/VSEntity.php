<?php
/**
 * Class VSEntity
 */

class VSEntity {
	private static $__instance = null;
	public $Id = null;
	public $ParentId = null;
	public $Code = null;
	public $Status = null;
	public $FirstName = null;
	public $LastName = null;
	public $Email = null;
	public $Phone = null;
	public $Address = null;
	public $City = null;
	public $State = null;
	public $Zipcode = null;
	public $Country = null;
	public $Title = null;
	public $Slug = null;
	public $Heading = null;
	public $Intro = null;
	public $Content = null;
	public $TitleTag = null;
	public $Keyword = null;
	public $Description = null;
	public $Image = null;
	public $ImageTitle = null;
	public $ImageDescription = null;
	public $ImageAlt = null;
	public $Category = null;
	public $Brand = null;
	public $MadeIn = null;
	public $Color = null;
	public $Price = null;
	public $PricePromo = null;
	public $PriceGold = null;
	public $Percent = null;
	public $Stock = null;
	public $Special = null;
	public $Manufacture = null;
	public $Size = null;
	public $DeletedAt = null;
	public $CreatedAt = null;
	public $UpdatedAt = null;

	/**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {
	}

	public function getId() {
		return $this->Id;
	}

	public function setId($value) {
		$this->Id = (int) $value;
	}

	public function getParentId() {
		return $this->ParentId;
	}

	public function setParentId($value) {
		$this->ParentId = $value;
	}

	public function getCode() {
		return $this->Code;
	}

	public function setCode($value) {
		$this->Code = $value;
	}

	public function getStatus() {
		return $this->Status;
	}

	public function setStatus($value) {
		$this->Status = $value;
	}

	public function getFirstName() {
		return $this->FirstName;
	}

	public function setFirstName($value) {
		$this->FirstName = $value;
	}

	public function getLastName() {
		return $this->LastName;
	}

	public function setLastName($value) {
		$this->LastName = $value;
	}

	public function getEmail() {
		return $this->Email;
	}

	public function setEmail($value) {
		$this->Email = $value;
	}

	public function getPhone() {
		return $this->Phone;
	}

	public function setPhone($value) {
		$this->Phone = $value;
	}

	public function getAddress() {
		return $this->Address;
	}

	public function setAddress($value) {
		$this->Address = $value;
	}

	public function getCity() {
		return $this->City;
	}

	public function setCity($value) {
		$this->City = $value;
	}

	public function getState() {
		return $this->State;
	}

	public function setState($value) {
		$this->State = $value;
	}

	public function getZipcode() {
		return $this->Zipcode;
	}

	public function setZipcode($value) {
		$this->Zipcode = $value;
	}

	public function getCountry() {
		return $this->Country;
	}

	public function setCountry($value) {
		$this->Country = $value;
	}

	public function getSlug() {
		return $this->Slug;
	}

	public function setSlug($value) {
		$this->Slug = $value;
	}

	public function getTitle($size = 0) {
		if ($size) {
			return VSString::cutString($this->Title, $size);
		}

		return $this->Title;
	}

	public function getCleanTitle() {
		return strtolower(VSString::removeAccent(str_replace("/", '-', trim($this->Title)), '-'));
	}

	public function setTitle($value) {
		$this->Title = $value;
	}

	public function getHeading() {
		return $this->Heading;
	}

	public function setHeading($value) {
		$this->Heading = $value;
	}

	public function getIntro() {
		return $this->Intro;
	}

	public function setIntro($value) {
		$this->Intro = $value;
	}

	public function getContent() {
		return $this->Content;
	}

	public function setContent($value) {
		$this->Content = $value;
	}

	public function getTitleTag() {
		return $this->TitleTag;
	}

	public function setTitleTag($value) {
		$this->TitleTag = $value;
	}

	public function getKeyword() {
		return $this->Keyword;
	}

	public function setKeyword($value) {
		$this->Keyword = $value;
	}

	public function getDescription() {
		return $this->Description;
	}

	public function setDescription($value) {
		$this->Description = $value;
	}

	public function getImage() {
		return $this->Image;
	}

	public function setImage($value) {
		$this->Image = $value;
	}

	public function getImageTitle() {
		return $this->ImageTitle;
	}

	public function setImageTitle($value) {
		$this->ImageTitle = $value;
	}

	public function getImageDescription() {
		return $this->ImageDescription;
	}

	public function setImageDescription($value) {
		$this->ImageDescription = $value;
	}

	public function getImageAlt() {
		return $this->ImageAlt;
	}

	public function setImageAlt($value) {
		$this->ImageAlt = $value;
	}

	public function getCategory() {
		return $this->Category;
	}

	public function setCategory($value) {
		$this->Category = $value;
	}

	public function getBrand() {
		return $this->Brand;
	}

	public function setBrand($value) {
		$this->Brand = $value;
	}

	public function getMadeIn() {
		return $this->MadeIn;
	}

	public function setMadeIn($value) {
		$this->MadeIn = $value;
	}

	public function getColor() {
		return $this->Color;
	}

	public function setColor($value) {
		$this->Color = $value;
	}

	public function getPrice() {
		return $this->Price;
	}

	public function setPrice($value) {
		$this->Price = $value;
	}

	public function getPricePromo() {
		return $this->PricePromo;
	}

	public function setPricePromo($value) {
		$this->PricePromo = $value;
	}

	public function getPriceGold() {
		return $this->PriceGold;
	}

	public function setPriceGold($value) {
		$this->PriceGold = $value;
	}

	public function getPercent() {
		return $this->Percent;
	}

	public function setPercent($value) {
		$this->Percent = $value;
	}

	public function getStock() {
		return $this->Stock;
	}

	public function setStock($value) {
		$this->Stock = $value;
	}

	public function getSpecial() {
		return $this->Special;
	}

	public function setSpecial($value) {
		$this->Special = $value;
	}

	public function getManufacture() {
		return $this->Manufacture;
	}

	public function setManufacture($value) {
		$this->Manufacture = $value;
	}

	public function getSize() {
		return $this->Size;
	}

	public function setSize($value) {
		$this->Size = $value;
	}

	public function getDeletedAt() {
		return $this->DeletedAt;
	}

	public function setDeletedAt($value) {
		$this->DeletedAt = $value;
	}

	public function getCreatedAt() {
		return $this->CreatedAt;
	}

	public function setCreatedAt($value) {
		$this->CreatedAt = $value;
	}

	public function getUpdatedAt() {
		return $this->UpdatedAt;
	}

	public function setUpdatedAt($value) {
		$this->UpdatedAt = $value;
	}

	/*public function __call($method, $args) {
			return self::processCall($method, $args);
		}

		public static function __callStatic($method, $args) {
			return self::processCall($method, $args);
		}

		public static function processCall($method, $args) {
			$fields = array('Id');
			if (substr($method, 0, 3) == 'get') {
				$field = str_replace('get', '', $method);
				if (!in_array($field, $fields)) {
					VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No GET method " . $method . ": " . __LINE__);
					return null;
				}
				return eval('$this->get' . $field . '();');
			}
			if (substr($method, 0, 3) == 'set') {
				$field = str_replace('set', '', $method);
				if (!in_array($field, $fields)) {
					VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No SET method " . $method . ": " . __LINE__);
					return null;
				}
				eval('$this->set' . $field . '(' . $args[0] . ');');
			}
	*/

	public function load($object = null, $className = '', $functionName = 'index') {
		if (empty($className)) {
			$className = VSString::getEntityName(get_class($object));
		}
		if (!empty($object)) {
			$calledClass = get_class($object);
			$vsController = VS . CONTROLLER;
			$vsModel = VS . MODEL;
			if (!empty($calledClass) && ($object instanceof $vsController == false) && ($object instanceof $vsModel == false)) {
				$error = 'The Entity should access from the Controller or Model';
				VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - " . $error . ": " . __LINE__);
				die($error);
			}
		}
		$moduleName = VSString::getModuleName($className);
		$paths = VSArray::getModulePaths($moduleName, $className);
		foreach ($paths as $value) {
			if (file_exists($value)) {
				//s($value);exit;
				$vs = new VSLoad($className, $value);
				$model = $vs->getInstance();
				if (method_exists($model, $functionName)) {
					//s($functionName);exit;
					$model->$functionName();
					//s($model);exit;
				}
				return $model;
			}
		}
		return null;
	}
}