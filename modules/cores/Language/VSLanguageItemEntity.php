<?php
/**
 * Class VSLanguageItemEntity
 * @category Module
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSLanguageItemEntity extends VSEntity
{
    private static $__instance = null;

    private $__isTranslated = false;

    public function setTranslated() {
        $this->__isTranslated = true;
    }

    public function isTranslated() {
        return $this->__isTranslated;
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
