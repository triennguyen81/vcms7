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
        $this->module = VSModel::getInstance()->load('VSModuleModel');
        $this->lang   = VSLanguagePublic::getInstance();

        $publicTheme        = $this->setting->s('global_public_theme', 'public');
        $publicThemePath    = VS_THEME_PATH . $publicTheme . '/';
        $publicThemeUrl     = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view         = VSView::getInstance($this, $publicThemePath);
        $supportOnlineModel = VSModel::getInstance()->load('VSSupportOnlineModel');

        $this->view->addGlobal('listSupportOnline', $supportOnlineModel->getAllPublic());
        $this->view->addGlobal('BASE_URL', BASE_URL);
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);
        $this->view->addGlobal('PUBLIC_ASSETS_URL', $publicThemeUrl . 'assets/');
        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());

        $this->menu = VSMenu::getInstance();
        $this->view->addGlobal('MENU', $this->menu);
        $this->category = VSCategory::getInstance();
        $this->view->addGlobal('CATEGORY', $this->category);
    }

}
