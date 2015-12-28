<?php

/**
 * Class VSView
 * The part that handles all the output
 */

require_once TEMPLATE_ENGINE_LIBS_PATH;

class VSView
{
    private static $__instance = null;
    public static $__loader;
    public static $__twig;
    public static $loadPath = '';
    public static $hasCache = 'no';

    /**
     * getInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (!isset(self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        if (!self::$__loader && !self::$__twig) {
            Twig_Autoloader::register();
            try {
                self::$__loader = new Twig_Loader_Filesystem(VS_ADMIN_THEME_PATH);
                self::$__twig   = new Twig_Environment(self::$__loader, array('cache' => VS_VIEWS_CACHE_PATH));
                self::$__twig   = new Twig_Environment(self::$__loader);
            } catch (Exception $e) {
            }
        }
        // set template variables
        self::$__twig->addGlobal('VS_VENDOR_URL', BASE_URL . 'themes' . DS . 'vendor' . DS);
        self::$__twig->addGlobal('BASE_URL', BASE_URL);
        self::$__twig->addGlobal('BASE_ADMIN', BASE_ADMIN);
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
        $moduleName = VSString::getModuleName($className);
        self::$__twig->addGlobal('BASE_MODULE', '?vs=' . $moduleName);
        self::$__twig->addGlobal('BASE_ACTION', '&act=' . $functionName);

        // load template
        $template = self::$__twig->loadTemplate($moduleName . DS . $functionName . VIEW_EXT);
        // render template
        echo $template->render($viewData);
        exit;
    }

    public function setGlobal($key, $group)
    {
        self::$__twig->addGlobal($key, VSConfig::getSetting($key, $group));
    }

    /**
     * simply includes (=shows) the view. this is done from the controller. In the controller, you usually say
     * $this->view->render('help/index'); to show (in this example) the view index.php in the folder help.
     * Usually the Class and the method are the same like the view, but sometimes you need to show different views.
     * @param string $filename Path of the to-be-rendered view, usually folder/file(.php)
     * @param array $data Data to be used in the view
     */
    public function render($filename, $data = null)
    {
        if ($data) {
            foreach ($data as $key => $value) {
                $this->{$key} = $value;
            }
        }

        require VSConfig::get('PATH_VIEW') . '_templates/header.php';
        require VSConfig::get('PATH_VIEW') . $filename . PHP_EXT;
        require VSConfig::get('PATH_VIEW') . '_templates/footer.php';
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
        if (!is_array($filenames)) {
            self::render($filenames, $data);
            return false;
        }

        if ($data) {
            foreach ($data as $key => $value) {
                $this->{$key} = $value;
            }
        }

        require VSConfig::get('PATH_VIEW') . '_templates/header.php';

        foreach ($filenames as $filename) {
            require VSConfig::get('PATH_VIEW') . $filename . PHP_EXT;
        }

        require VSConfig::get('PATH_VIEW') . '_templates/footer.php';
    }

    /**
     * Same like render(), but does not include header and footer
     * @param string $filename Path of the to-be-rendered view, usually folder/file(.php)
     * @param mixed $data Data to be used in the view
     */
    public function renderWithoutHeaderAndFooter($filename, $data = null)
    {
        if ($data) {
            foreach ($data as $key => $value) {
                $this->{$key} = $value;
            }
        }

        require VSConfig::get('PATH_VIEW') . $filename . PHP_EXT;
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
        // echo out the feedback messages (errors and success messages etc.),
        // they are in $_SESSION["feedback_positive"] and $_SESSION["feedback_negative"]
        require VSConfig::get('PATH_VIEW') . '_templates/feedback.php';

        // delete these messages (as they are not needed anymore and we want to avoid to show them twice
        VSSession::set('feedback_positive', null);
        VSSession::set('feedback_negative', null);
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
        $split_filename    = explode("/", $filename);
        $active_controller = $split_filename[0];

        if ($active_controller == $navigation_controller) {
            return true;
        }

        return false;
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
        $split_filename = explode("/", $filename);
        $active_action  = $split_filename[1];

        if ($active_action == $navigation_action) {
            return true;
        }

        return false;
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
        $split_filename    = explode("/", $filename);
        $active_controller = $split_filename[0];
        $active_action     = $split_filename[1];

        $split_filename        = explode("/", $navigation_controller_and_action);
        $navigation_controller = $split_filename[0];
        $navigation_action     = $split_filename[1];

        if ($active_controller == $navigation_controller and $active_action == $navigation_action) {
            return true;
        }

        return false;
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
        self::$hasCache = 'yes';
    }

    public function offCache()
    {
        self::$hasCache = 'no';
    }

    public function setPath($path)
    {
        $path = !isset($path[2]) ? VIEWS_PATH : $path;

        self::$loadPath = $path;
    }

    public function resetPath()
    {
        self::$loadPath = VIEWS_PATH;
    }

    public function getPath()
    {
        $path = !isset(self::$loadPath[2]) ? VIEWS_PATH : self::$loadPath;

        self::$loadPath = $path;

        return $path;
    }

    public function makeWithPath($viewName = '', $viewData = array(), $path)
    {
        self::setPath($path);

        self::make($viewName, $viewData);

        self::resetPath();
    }

    public function parseWithPath($viewName = '', $viewData = array(), $path, $timeLive = 10)
    {
        self::setPath($path);

        self::parse($viewName, $viewData, $timeLive);

        self::resetPath();
    }

    public function parse($viewName = '', $viewData = array(), $timeLive = 10)
    {

        $path = self::getPath() . $viewName . '.php';

        if (!file_exists($path)) {
            return false;
        }

        $pathMd5 = md5($path);

        if (!Cache::hasKey('templates/' . $pathMd5, $timeLive, '.php')) {

            $fileData = file_get_contents($path);

            $fileData = Shortcode::loadInTemplate($fileData);

            $fileData = Shortcode::toHTML($fileData);

            $fileData = Shortcode::load($fileData);

            // $fileMd5=md5($fileData);

            Cache::saveKey('templates/' . $pathMd5, $fileData, '.php');
        }

        $path = ROOT_PATH . 'application/caches/templates/';

        self::setPath($path);

        self::make($pathMd5, $viewData);

        self::resetPath();
    }

    public function loadCache($path)
    {
        if (self::$hasCache == 'yes') {
            $md5Data = md5($path);

            if ($loadCache = Cache::loadKey($md5Data, -1)) {
                return $loadCache;
            }
        }

        return false;
    }

    public function saveCache($path)
    {
        if (self::$hasCache == 'yes') {
            $viewsData = ob_get_contents();

            ob_end_clean();

            $md5Data = md5($path);

            Cache::saveKey($md5Data, $viewsData);
        }
    }
}
