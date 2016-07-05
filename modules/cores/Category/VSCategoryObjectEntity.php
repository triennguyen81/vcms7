<?php
/**
 * Class VSCategoryObjectEntity
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSCategoryObjectEntity extends VSEntity
{
    private static $__instance = null;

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
