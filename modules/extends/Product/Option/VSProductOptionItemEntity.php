<?php
/**
 * Class VSProductOptionItemEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'VSProductOptionItemProperty' . PHP_EXT;

class VSProductOptionItemEntity extends VSEntity {
    private static $__instance = null;
    private $__property = '';

    public function property() {
        return $this->__property;
    }

    public function setProperty(VSProductOptionItemProperty $property) {
        $this->__property = $property;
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

    public function __construct()
    {
    }
}
