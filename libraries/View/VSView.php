<?php

/**
 * Class VSView
 * The part that handles all the output
 */

require_once VS_VENDOR_PATH . 'Twig' . DS . 'lib' . DS . 'Twig' . DS . 'Autoloader' . PHP_EXT;

class VSView
{
    private static $__instance = null;
    private static $__path     = "";

    private static $__loader;
    private static $__templateEngine;
    public static $loadPath      = '';
    public static $hasCache      = 'no';
    private static $__breadcrumb = array();
    private static $__titleTag   = "";
    private static $__title      = "";
    public static $output        = "";

    public function getPath()
    {
        return self::$__path;
    }

    public function setTitleTag($titleTag = "")
    {
        self::$__titleTag = $titleTag;
    }

    public function setTitle($title = "")
    {
        self::$__title = $title;
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance($object = null, $path = VS_ADMIN_THEME_PATH, $cache = VS_VIEWS_CACHE_PATH)
    {
        if (self::$__instance === null) {
            self::$__instance = new self($object, $path, $cache);
            self::$__path     = $path;
        }

        return self::$__instance;
    }

    public function __construct($object = null, $path = VS_ADMIN_THEME_PATH, $cache = VS_VIEWS_CACHE_PATH)
    {
        if (!self::$__loader && !self::$__templateEngine) {
            Twig_Autoloader::register();
            try {
                self::$__loader         = new Twig_Loader_Filesystem($path);
                self::$__templateEngine = new Twig_Environment(self::$__loader, array('cache' => $cache, 'debug' => TEMPLATE_DEBUG));
                self::$__templateEngine->addExtension(new Twig_Extension_Debug());
            } catch (Exception $e) {
            }
        }
        // Adding VCMS token parser, just for admin only
        // if(defined('VS_ADMIN')) {
        VSCustomTag::add(self::$__templateEngine);
        // }
        // set template variables
        self::addGlobal('VENDOR_THEME_URL', BASE_URL . 'themes/vendor/');
        self::addGlobal('BASE_URL', BASE_URL);
    }

    /**
     * Adding navagtion item to breadcrumb.
     * @author Tony Nguyen
     */
    public static function addNav($title, $path = "", $icon = "")
    {
        $nav = array('title' => $title, 'path' => $path);
        if (!empty($icon)) {
            $nav['icon'] = $icon;
        }

        self::$__breadcrumb[] = $nav;
    }

    /**
     * Set breadcrumb array empty
     * @return array breadcrumb array
     * @author asmking
     */
    public static function clearNav()
    {
        self::$__breadcrumb = array();
    }

    public function addGlobal($key, $value)
    {
        self::$__templateEngine->addGlobal($key, $value);
    }

    public function renderFile($viewFile, $viewData = array(), $output = true)
    {
        $views = explode("/", $viewFile);

        // load template
        $template = self::$__templateEngine->loadTemplate(ucfirst($views[0]) . DS . strtolower($views[1]) . VIEW_EXT);
        // render template
        if ($output) {
            echo $template->render($viewData);
            return;
        }

        return $template->render($viewData);
    }

    public function make($viewData = array())
    {
        $trace     = debug_backtrace();
        $className = $trace[1]['class'];
        if (strpos($className, CONTROLLER) === false) {
            die('The View should access from the Controller');
        }
        $functionName = $trace[1]['function'];
        $removes      = array('get', 'post');
        foreach ($removes as $key => $value) {
            $functionName = str_replace($value, "", $functionName);
        }
        $moduleName = VSModule::parse($className);
        $baseModule = VSModule::getURI(VSRequest::vs(0));
        VSSession::set('MODULE_NAME', strtolower($moduleName));
        self::addGlobal('BASE_MODULE', $baseModule);
        if (defined('VS_ADMIN')) {
            self::addGlobal('MODULE_URL', BASE_URL . BASE_ADMIN . $baseModule . SLASH);
        } else {
            self::addGlobal('MODULE_URL', BASE_URL . BASE_INDEX . $baseModule . SLASH);
        }
        self::addGlobal('BASE_ACTION', $functionName);

        // Check if there is any message need to render
        if ($errors = VSSessionFlash::get('errors')) {
            self::addGlobal('ERRORS', $errors);
        }

        if ($msg = VSSessionFlash::get('message')) {
            self::addGlobal('MESSAGE', $msg);
        }
        // Adding breadcrumb
        self::addGlobal('BREADCRUMB', self::$__breadcrumb);

        if (empty(self::$__title)) {
            if (defined('VS_VCMS')) {
                self::$__title = VSSetting::s('home_title', 'Viet Solution');
            }
        }
        self::addGlobal('TITLE', self::$__title);

        if (empty(self::$__titleTag)) {
            self::$__titleTag = self::$__title;
        }
        self::addGlobal('TITLETAG', self::$__titleTag);
        // load template
        // Translate module name if this request is in virutal app
        $moduleName = VSVirtual::getInstance()->translateView($moduleName, $functionName);
        $template   = self::$__templateEngine->loadTemplate($moduleName . DS . $functionName . VIEW_EXT);
        // render template
        echo $template->render($viewData);
    }

    public function render($viewFile, $viewData = array())
    {
        $views = explode("/", $viewFile);

        $baseModule = VSModule::getURI(VSRequest::vs(0));
        if (defined('VS_ADMIN')) {
            self::addGlobal('MODULE_URL', BASE_URL . BASE_ADMIN . $baseModule . SLASH);
        } else {
            self::addGlobal('MODULE_URL', BASE_URL . BASE_INDEX . $baseModule . SLASH);
        }
        // Check if there is any message need to render
        if ($errors = VSSessionFlash::get('errors')) {
            self::addGlobal('ERRORS', $errors);
        }

        if ($msg = VSSessionFlash::get('message')) {
            self::addGlobal('MESSAGE', $msg);
        }
        // Adding breadcrumb
        self::addGlobal('BREADCRUMB', self::$__breadcrumb);

        if (empty(self::$__title)) {
            if (defined('VS_VCMS')) {
                self::$__title = VSSetting::s('home_title', 'Viet Solution');
            }
        }
        self::addGlobal('TITLE', self::$__title);

        if (empty(self::$__titleTag)) {
            self::$__titleTag = self::$__title;
        }
        self::addGlobal('TITLETAG', self::$__titleTag);
        // Translate module name if this request is in virutal app
        $moduleName = VSVirtual::getInstance()->translateView($views[0], $views[1]);
        // load template
        $template = self::$__templateEngine->loadTemplate(ucfirst($moduleName) . DS . strtolower($views[1]) . VIEW_EXT);
        // render template
        echo $template->render($viewData);
    }

    /**
     * Similar to render, but accepts an array of separate views to render between the header and footer. Use like
     * the following: $this->view->renderMulti(array('help/index', 'help/banner'));
     * @param array $filenames Array of the paths of the to-be-rendered view, usually folder/file(.php) for each
     * @param array $data Data to be used in the view
     * @return bool
     */
    public function renderMulti($filenames, $data = null)
    {
    }

    /**
     * Same like render(), but does not include header and footer
     * @param string $filename Path of the to-be-rendered view, usually folder/file(.php)
     * @param mixed $data Data to be used in the view
     */
    public function renderWithoutHeaderAndFooter($filename, $data = null)
    {
    }

    /**
     * Renders pure JSON to the browser, useful for API construction
     * @param $data
     */
    public function renderJSON($data)
    {
        header("Content-Type: application/json");
        echo json_encode($data);
    }

    /**
     * renders the feedback messages into the view
     */
    public function renderFeedbackMessages()
    {
    }

    /**
     * Checks if the passed string is the currently active controller.
     * Useful for handling the navigation's active/non-active link.
     *
     * @param string $filename
     * @param string $navigation_controller
     *
     * @return bool Shows if the controller is used or not
     */
    public function checkForActiveController($filename, $navigation_controller)
    {
    }

    /**
     * Checks if the passed string is the currently active controller-action (=method).
     * Useful for handling the navigation's active/non-active link.
     *
     * @param string $filename
     * @param string $navigation_action
     *
     * @return bool Shows if the action/method is used or not
     */
    public function checkForActiveAction($filename, $navigation_action)
    {
    }

    /**
     * Checks if the passed string is the currently active controller and controller-action.
     * Useful for handling the navigation's active/non-active link.
     *
     * @param string $filename
     * @param string $navigation_controller_and_action
     *
     * @return bool
     */
    public function checkForActiveControllerAndAction($filename, $navigation_controller_and_action)
    {
    }

    /**
     * Converts characters to HTML entities
     * This is important to avoid XSS attacks, and attempts to inject malicious code in your page.
     *
     * @param  string $str The string.
     * @return string
     */
    public function encodeHTML($str)
    {
        return htmlentities($str, ENT_QUOTES, 'UTF-8');
    }

    public function onCache()
    {
    }

    public function offCache()
    {
    }

    public function setPath($path)
    {
    }

    public function resetPath()
    {
    }

    public function makeWithPath($viewName = '', $viewData = array(), $path)
    {
    }

    public function parseWithPath($viewName = '', $viewData = array(), $path, $timeLive = 10)
    {
    }

    public function parse($viewName = '', $viewData = array(), $timeLive = 10)
    {
    }

    public function loadCache($path)
    {
    }

    public function saveCache($path)
    {
    }
}
