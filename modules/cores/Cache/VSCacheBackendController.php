<?php
/**
 * Class VSCacheBackendController
 * @category Module
 * @package Cache
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Cache 1.0
 */

class VSCacheBackendController extends VSControllerBackend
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
        parent::__construct();
        // $this->model = VSModel::load($this);
    }

    public function opCacheReset() {
        if(VSOpCache::isEnabled()) return;


    }
}
