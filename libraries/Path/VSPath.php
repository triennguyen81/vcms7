<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend {
	protected $_tableName = TABLE_PREFIX."paths";
    protected $_primaryKey = "paths_id";
	protected $_fieldPrefix = "paths_";

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance($controller)
    {
        if (null === self::$__instance) {
            self::$__instance = new self($controller);
        }

        return self::$__instance;
    }

	public function __construct($controller) {
		parent::__construct();

		$this->_entity = VSEntity::getInstance()->load($this);
	}
}
