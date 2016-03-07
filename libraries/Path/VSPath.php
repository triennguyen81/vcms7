<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend {
	private static $__instance = null;

	protected $_tableName = TABLE_PREFIX."paths";
    protected $_primaryKey = "paths_id";
	protected $_fieldPrefix = "paths_";

	public function getReal($alias = "") {
		if(empty($alias)) return;
		
		$pathData = $this->get(array(),array($this->_fieldPrefix.'alias' => $alias));

		if(empty($pathData)) return $alias;

		$path = $this->_entity->init(current($pathData));

		return $path->getReal();
	}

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

	public function __construct() {
		parent::__construct();

		$this->_entity = VSEntity::getInstance()->load($this);
	}
}
