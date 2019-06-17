<?php
/**
 * Class VSControllerPublic
 * An library class extends from VSController. This contain pool method that
 * common used of Public controller. Any Public controller should be inherited
 * by this class.
 * @category Library
 * @package Controller
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */

class VSControllerPublic extends VSController
{
    private static $__instance = null;
    // public $admin;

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

        $this->module = VSModel::load('Module');
        $this->lang   = VSLanguagePublic::getInstance();

        $publicTheme = VSTheme::get();

        require_once VS_THEME_PATH . $publicTheme . DS . 'VSThemeLoader' . PHP_EXT;
        $publicThemePath = VS_THEME_PATH . $publicTheme . '/';
        $publicThemeUrl  = BASE_URL . 'themes/' . $publicTheme . '/';
        $this->view      = VSView::getInstance($this, $publicThemePath, VS_THEMES_CACHE_PATH . $publicTheme);
        $this->view->addGlobal('PUBLIC_THEME_URL', $publicThemeUrl);
        $this->view->addGlobal('PUBLIC_ASSETS_URL', $publicThemeUrl . 'assets/');
        // Global assets URL
        $globalAssetsURL = BASE_URL . 'themes/global/';
        $this->view->addGlobal('GLOBAL_ASSETS_URL', $globalAssetsURL);

        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('FILE', VSFileHandler::getInstance());
        $this->view->addGlobal('PATH', VSPath::getInstance());
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('REQUEST', $this->request);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
        $this->view->addGlobal('STRING', VSString::getInstance());

        $this->admin = VSAdmin::getAuthenticated();
        $this->view->addGlobal('ADMIN', $this->admin);

        // Add menu variable to view
        $this->menu = VSMenu::getInstance();
        $this->view->addGlobal('MENU', $this->menu);

        $aliasPath = VSPath::getInstance()->getByReal(VSRequest::vs(), VSPath::NON_REDIRECT);
        if ($aliasPath instanceof VSPathEntity) {
            $aliasPath = $aliasPath->getAlias();
        } else {
            $vs = VSRequest::vs();
            if (!empty(VSRequest::vs(2))) {
                $aliasPath = VSString::removeLast($vs, '/') . '/' . intval(VSRequest::vs(2));
            } else {
                $aliasPath = $vs;
            }
        }

        $this->view->setCanonical(VSURL::base() . $aliasPath);
        // Adding breadcrumb
        $this->view->addNav($this->lang->t('home_page_link_title', 'Trang chủ'), VSURL::base());
    }

    /**
     * Build filter parameters from url.
     * @param  integer $index - Index of vs param to extract from till the end.
     * @return array         - List of filter params and its value.
     */
    protected function _buildFiltersFromUrl($index = 0)
    {
        $filters        = [];
        $filterPartials = $this->request->from($index);
        foreach ($filterPartials as $partial) {
            $parts = VSString::explode($partial, ':');
            if (!isset($parts[1])) {
                $filters[$parts[0]] = true;
            } elseif ($parts[1] == '') {
                continue;
            } else {
                if(VSString::has($parts[1],'|')) {
                    $subParts = VSString::explode($parts[1], ',');
                    foreach($subParts as $subPart) {
                        $values = VSString::explode($subPart, '|');
                        $filters[$parts[0]][$values[0]] = $values[1];
                    }
                }
                else {
                    $filters[$parts[0]] = VSString::explode($parts[1], ',');
                }
            }

        }

        return $filters;
    }

    protected function _buildFilterPath($filters = [], $ignores = [])
    {
        $path   = '';
        foreach ($filters as $key => $filter) {
            if (in_array($key, $ignores)) {
                continue;
            }

            if (is_array($filter)) {
                $path .= '/' . $key . ':' . VSString::implode(',', $filter);
            } else {
                $path .= '/' . $key . (!is_bool($filter)?':' . $filter:'');
            }

        }

        return $path;
    }

    /**
     * Initialize for public processing.
     */
    public function init()
    {
        // Just for debuging
        // $this->menu->render('main');
        // Get theme loader
        $publicLoader = VSThemeLoader::getInstance();
        $actionName   = VSRequest::getInstance()->getActionName();
<<<<<<< HEAD
        $moduleName   = VSModule::parseModuleName($this);
        $methodAction = 'init' . ucfirst($actionName) . $moduleName;
        $methodModule = 'init' . $moduleName;

=======
        $moduleName   = VSModule::parseName($this);
        $methodAction = 'init' . ucfirst($actionName) . $moduleName;
        $methodModule = 'init' . $moduleName;
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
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

    public function finalize()
    {
        // Get theme loader
        $publicLoader = VSThemeLoader::getInstance();
        $actionName   = VSRequest::getInstance()->getActionName();
        $moduleName   = VSModule::parseName($this);
        $methodAction = 'final' . ucfirst($actionName) . $moduleName;
        $methodModule = 'final' . $moduleName;

        // Calling custom action hook
        if (method_exists($publicLoader, $methodAction)) {
            $publicLoader->$methodAction($this);
        }

        // Calling custom module hook
        if (method_exists($publicLoader, $methodModule)) {
            $publicLoader->$methodModule($this);
        }

        // Call final loading for global
        if (method_exists($publicLoader, 'finalGlobalLoad')) {
            $publicLoader->finalGlobalLoad($this);
        }
    }

    /**
     * Use this when something is not found. Gives back a proper 404 header response plus a normal page (where you could
     * show a well-designed error message or something more useful for your users).
     * You can see this in action in action in /core/Application.php -> __construct
     */
    public function error404($message = '')
    {
        if (!($this instanceof VSVirtualPublicController)) {
            // Find down the reason
            // Check if module is installed
            // $reason = $this->__get404ReasonCode();
            // ddd($reason);
            $is404 = true;
            if(VSModule::checkInstall('Seo')) {
                $modelSEO = VSModel::load('Seo');
                $modelURLRemoval = VSModel::load($modelSEO, 'URLRemoval');
                if($modelURLRemoval->hasPath(ltrim($_SERVER['REQUEST_URI'],'/'))) {
                    $is404 = false;
                }
            }

            if($is404)  header('HTTP/1.0 404 Not Found', true, 404);
            else header('HTTP/1.0 410 Gone', true, 410);

            $publicLoader = VSThemeLoader::getInstance();
            if(VSSystem::hasMethod($publicLoader, 'errorLoader')) {
                $publicLoader->errorLoader($this);
            }
            
            // clear breadcrumb when view page 404
            $this->view->clearNav();
            $this->view->render('Error/404', array(
                'message' => $message,
            ));

            exit;
        }
    }

    // private function __get404ReasonCode() {
    //     $moduleName = ucfirst(VSRequest::vs(0));
    //     $className = get_class($this);
    //     // Error from main routing, no alias, no item, module or action
    //     if($className == 'VSControllerPublic') return 100;
    //     // Module checking
    //     $virtual = VSVirtual::getInstance();
    //     $realModuleName = $virtual->revertPath($moduleName);
    //     if(!VSModule::checkInstall($realModuleName)) return 110; // Module not installed
    //     if(!VSModule::publicCheck($realModuleName)) return 111; // Module is not enabled for public
    //
    //     $action = VSRequest::vs(1);
    //     if($action == 'category') {
    //         $categoryId = VSRequest::vs(2);
    //         $modelCategory = VSModel::load('Category');
    //         try {
    //             $category = $modelCategory->getItem($categoryId);
    //         }
    //         catch(VSException $e) { return 110; } // Category does not existed
    //
    //         if($category->getStatus() < 1) return 111; // Category is not enabled
    //     }
    //
    //     if($action == 'detail') {
    //         $model = VSModel::load($realModuleName);
    //         try {
    //             $item = $model->getItem($item);
    //         } catch(VSException $e) { return 120; } // Item not existed
    //
    //         if($item->getStatus() < 1) return 121; // Item does not enabled
    //     }
    // }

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
