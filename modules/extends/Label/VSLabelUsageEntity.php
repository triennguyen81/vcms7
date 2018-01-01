<?php
/**
 * Class VSLabelUsageEntity
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSLabelUsageEntity extends VSEntity {
    private $__labelIds = array();

    public function isInLabel($id) {
        if(in_array($id,$this->__labelIds)) return true;

        return false;
    }

    public function addLabelId($id = 0) {
        $this->__labelIds[] = $id;
    }

    public function addLabelIds($ids = array()) {
        $this->__labelIds = array_merge($ids,$this->__labelIds);
    }
    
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

    public function __construct()  {
        parent::__construct();
    }
}
