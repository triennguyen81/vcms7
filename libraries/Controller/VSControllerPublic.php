<?php
/**
 * Class VSControllerPublic
 * @category Library
 * @package Controller
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

        $publicTheme = $this->setting->s('global_public_theme', 'public');
        require_once VS_THEME_PATH . $publicTheme . DS . "VSThemeLoader" . PHP_EXT;
        $publicThemePath = VS_THEME_PATH . $publicTheme . '/';
        $publicThemeUrl  = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view      = VSView::getInstance($this, $publicThemePath, VS_THEMES_CACHE_PATH . $publicTheme);

        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);
        $this->view->addGlobal('PUBLIC_ASSETS_URL', $publicThemeUrl . 'assets/');
        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('PATH', VSPath::getInstance());
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());

        $aliasPath = VSPath::getInstance()->getByReal(VSRequest::vs(), VSPath::NON_REDIRECT);
        if ($aliasPath instanceof VSPathEntity) {
            $aliasPath = $aliasPath->getAlias();
        }
        $this->view->setCanonical(VSUrl::base() . $aliasPath);
        // Adding breadcrumb
        $this->view->addNav($this->lang->t('home_page_link_title',"Trang chủ"),'');
        // Module breadcrumb
        if(!empty($this->request->vs(0)) && VSSetting::s($this->request->vs(0).'_show_module_breadcrumb',1)) {
            $link = (!$this->request->vs(1) || $this->request->vs(1) == 'index') ? '' : $this->request->vs(0);
            $this->view->addNav($this->lang->t($this->request->vs(0) . "_nav", ucfirst($this->request->vs(0))), $link);
        }
    }

    /**
     * Initialize for public processing.
     */
    public function init()
    {
        // Add menu variable to view
        $this->menu = VSMenu::getInstance();
        $this->view->addGlobal('MENU', $this->menu);
        // Just for debuging
        // $this->menu->render('topmenu');
        // Get theme loader
        $publicLoader = VSThemeLoader::getInstance();
        $actionName   = VSRequest::getInstance()->getActionName();
        $moduleName = VSModule::parseModuleName($this);
        $methodAction = "init".ucfirst($actionName).$moduleName;
        $methodModule = "init".$moduleName;

        // Load all global processing
        $publicLoader->globalLoad($this);
        // Calling module custom hook
        if (method_exists($publicLoader, $methodModule)) {
            $publicLoader->$methodModule($this);
        }

        // Calling action custom hook
        if (method_exists($publicLoader, $methodAction)) {
            $publicLoader->$methodAction($this);
        }
    }

    public function finalize() {
        // Get theme loader
        $publicLoader = VSThemeLoader::getInstance();
        $actionName   = VSRequest::getInstance()->getActionName();
        $moduleName = VSModule::parseModuleName($this);
        $methodAction = "final".ucfirst($actionName).$moduleName;
        $methodModule = "final".$moduleName;

        // Calling custom action hook
        if (method_exists($publicLoader, $methodAction)) {
            $publicLoader->$methodAction($this);
        }

        // Calling custom module hook
        if (method_exists($publicLoader, $methodModule)) {
            $publicLoader->$methodModule($this);
        }

        // Call final loading for global
        if(method_exists($publicLoader,'finalGlobalLoad')) {
            $publicLoader->finalGlobalLoad($this);
        }

        if(!empty($this->model) && method_exists($this->model, 'getPagingElements') && $paging = $this->model->getPagingElements()) {
            $this->view->addGlobal('paging',$paging);
            $this->view->addGlobal('paramString', VSUrl::serialize(VSArray::removeKeys($this->request->get(),array('vs','page'))));
        }
    }

    /**
     * Use this when something is not found. Gives back a proper 404 header response plus a normal page (where you could
     * show a well-designed error message or something more useful for your users).
     * You can see this in action in action in /core/Application.php -> __construct
     */
    public function error404()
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
