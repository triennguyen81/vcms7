<<<<<<< HEAD
<?php
/**
 * Class VSFrontpagePublicController
 * @category Module
 * @package Frontpage
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSFrontpagePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
    }

    public function home()
    {
        $publicTheme = $this->setting->s('global_public_theme', 'public');
        require_once VS_THEME_PATH.$publicTheme.DS."VSThemeLoader".PHP_EXT;

        $publicLoader = VSThemeLoader::getInstance();
        $publicLoader->home($this);
    }
}
=======
<?php
/**
 * Class VSFrontpagePublicController
 * @category Module
 * @package Frontpage
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSFrontpagePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
    }

    public function home()
    {
        $publicTheme = $this->setting->s('global_public_theme', 'public');
        // require_once VS_THEME_PATH.$publicTheme.DS."VSThemeLoader".PHP_EXT;

        $publicLoader = VSThemeLoader::getInstance();
        $publicLoader->home($this);
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
