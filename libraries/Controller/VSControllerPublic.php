<<<<<<< HEAD
<?php
/**
 * Class VSControllerPublic
 */

class VSControllerPublic extends VSController
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $instance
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
        $this->module = VSModel::getInstance()->load('Module');
        $this->lang   = VSLanguagePublic::getInstance();

        $publicTheme     = $this->setting->s('global_public_theme', 'public');
        $publicThemePath = VS_THEME_PATH . $publicTheme . '/';
        $publicThemeUrl  = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view      = VSView::getInstance($this, $publicThemePath);

        $this->view->addGlobal('BASE_URL', BASE_URL);
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);
        $this->view->addGlobal('PUBLIC_ASSETS_URL', $publicThemeUrl . 'assets/');
        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('PATH', VSPath::getInstance());
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());

        $this->menu = VSMenu::getInstance();
        $this->view->addGlobal('MENU', $this->menu);
        // Just for debuging
        //$this->menu->render('topmenu');
        require_once VS_THEME_PATH . $publicTheme . DS . "VSThemeLoader" . PHP_EXT;
        $publicLoader = VSThemeLoader::getInstance();
        $publicLoader->globalLoad($this);
    }

}
=======
<?php
/**
 * Class VSControllerPublic
 */

class VSControllerPublic extends VSController
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $instance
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
        $this->module    = VSModel::getInstance()->load('Module');
        $this->lang      = VSLanguagePublic::getInstance();
        $publicTheme     = $this->setting->s('global_public_theme', 'public');
        $publicThemePath = VS_THEME_PATH . $publicTheme . '/';
        $publicThemeUrl  = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view      = VSView::getInstance($this, $publicThemePath);
        $aliasPath       = VSPath::getInstance()->getAlias(VSRequest::vs());

        $this->view->addGlobal('BASE_URL', BASE_URL);
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);
        $this->view->addGlobal('PUBLIC_ASSETS_URL', $publicThemeUrl . 'assets/');
        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('PATH', VSPath::getInstance());
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());
        $this->view->setCanonical(BASE_URL . $aliasPath);

        $this->menu = VSMenu::getInstance();
        $this->view->addGlobal('MENU', $this->menu);
        // Just for debuging
        //$this->menu->render('topmenu');
        require_once VS_THEME_PATH . $publicTheme . DS . "VSThemeLoader" . PHP_EXT;

        $publicLoader = VSThemeLoader::getInstance();
        $actionName   = VSRequest::getInstance()->getActionName();

        $publicLoader->globalLoad($this);

        if (method_exists($publicLoader, $actionName)) {
            $publicLoader->$actionName($this);
        }
    }

    /**
     * Use this when something is not found. Gives back a proper 404 header response plus a normal page (where you could
     * show a well-designed error message or something more useful for your users).
     * You can see this in action in action in /core/Application.php -> __construct
     */
    protected function error404()
    {
        if (!$this instanceof VSVirtualPublicController) {
            header('HTTP/1.0 404 Not Found', true, 404);
            $this->view->render('Error/404');
            exit;
        }
    }

    public function __call($method, $args)
    {
        return $this->processCall($method, $args);
    }

    public function processCall($method, $args)
    {
        if (!method_exists($this, $method)) {
            $this->error404();
        }
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
