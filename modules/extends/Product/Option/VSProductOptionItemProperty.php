<?php
/**
 * Class VSProductOptionItemProperty
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . "VSProductOptionItemText" .ENTITY. PHP_EXT;
require_once __DIR__ . DS . "VSProductOptionItemFile" .ENTITY. PHP_EXT;
require_once __DIR__ . DS . "VSProductOptionItemSelect".ENTITY. PHP_EXT;

class VSProductOptionItemProperty {
    protected $_itemId = 0;

    public function setItemId($itemId = 0) {
        $this->_itemId = intval($itemId);
    }

    public function getItemId() {
        return $this->_itemId;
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

    public function __construct($itemId = 0)
    {
        $this->setItemId($itemId);
    }
}
