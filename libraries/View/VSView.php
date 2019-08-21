<?php
/**
 * Class VSView
 * Handle VCMS presentation.
 * @category Library
 * @package View
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */

require_once __DIR__ . DS . 'VSCustomTag' . PHP_EXT;

class VSView
{
    private static $__instance = null;
    private static $__path     = '';

    private static $__loader;
    private static $__templateEngine;
    public static $loadPath           = '';
    public static $hasCache           = 'no';
    private static $__breadcrumb      = array();
    private static $__titleTag        = '';
    private static $__title           = '';
    private static $__metaDescription = '';
    private static $__metaKeyword     = '';
    private static $__canonical       = '';
    private static $__ampURL          = '';

    public static $output = '';

    public function getPath()
    {
        return self::$__path;
    }

    public function getModuleTitle()
    {
        try {
            $requestModule = VSRequest::vs(0);
            if (VSVirtual::getInstance()->isInVirtualApp()) {
                $module = VSVirtual::getInstance()->getByClass($requestModule);
            } else {
                $module = VSModule::getInstance()->getByClass($requestModule);
            }

            $moduleName = $module->getName();
        } catch (VSException $e) {

        }

        return VSLanguagePublic::getInstance()->t(VSRequest::vs(0) . '_title', $moduleName);
    }

    public static function getTitleTag()
    {
        return self::$__titleTag;
    }

    public function setTitleTag($titleTag = '')
    {
        self::$__titleTag = $titleTag;
    }

    public function setTitle($title = '')
    {
        self::$__title = $title;
    }

    public function setMetaDescription($desc = '')
    {
        self::$__metaDescription = strip_tags($desc);
    }

    public function getMetaKeyword()
    {
        return self::$__metaKeyword;
    }

    public function setMetaKeyword($kw = '')
    {
        self::$__metaKeyword = $kw;
    }

    public static function getCanonical()
    {
        return self::$__canonical;
    }

    /**
     * Set canonical URL. For Google SEO.
     * @param  string $url - URL to set as canonical.
     */
    public function setCanonical($url = '', $paging = true)
    {
        // For pagination
        $urlPaging = VSRequest::get('page') ? 'page=' . VSRequest::get('page') : '';

        if (false === $paging || empty($urlPaging)) {
            self::$__canonical = $url;
            return;
        }

        self::$__canonical = strpos($url, '?') === false ? $url . '?' . $urlPaging : $url . '&' . $urlPaging;
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance($object = null, $path = VS_ADMIN_THEME_PATH, $cache = '')
    {
        if (self::$__instance === null) {
            self::$__instance = new self($object, $path, $cache);
            self::$__path     = $path;
        }

        return self::$__instance;
    }

    public function __construct($object = null, $path = VS_ADMIN_THEME_PATH, $cache = '')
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
        VSCustomTag::add(self::$__templateEngine);
        // set template variables
        self::addGlobal('VENDOR_THEME_URL', BASE_URL . 'themes/vendor/');
        self::addGlobal('BASE_URL', VSURL::base());
        self::addGlobal('ROOT_URL', BASE_URL);
    }

    /**
     * Adding navagtion item to breadcrumb.
     * @param  string $title      - Title of navigation item.
     * @param  string $path       - Path of navigation item.
     * @param  string $icon       - Navigation item's icon.
     * @param  int    $position   - Position of nav (start from 1| -1: last)
     * @param  bool   $hasReplace - Replace or not
     */
    public static function addNav($title, $path = null, $icon = '', $position = 0, $hasReplace = false)
    {
        // Convert to alias
        if (!defined('VS_ADMIN') && !empty($path)) {
            /**
             * so it won't conflict with language slug in non-default language
             * In some action add nav just add path,
             * but add tag with object by item slug have language slug
             * That make breadcrumb path does not consistent.
             */
            $language = VSLanguagePublic::getInstance()->getLanguage();
            if(!$language->isDefault()) {
                $path = str_replace($language->getItemSlug().'/', '', $path);
            }

            $path = VSPath::getInstance()->getAlias($path, 1);
        }

        // Making nav array
        $nav = ['title' => $title, 'path' => $path];
        if (!empty($icon)) {
            $nav['icon'] = $icon;
        }

        /**
         * These code seem not finished yet. It look like for custom the Breadcrumb function.
         * Commented by Tony Nguyen
         */
        // if (VSArray::valid(self::$__breadcrumb) && !empty(self::$__breadcrumb) && count(self::$__breadcrumb) > 1 && $position > 0) {
        //     $arrTmp = array();
        //     foreach (self::$__breadcrumb as $k => $v) {
        //         if ($position == $k) {
        //             $arrTmp[] = $nav;
        //
        //             if ($hasReplace) {
        //                 continue;
        //             }
        //         }
        //
        //         $arrTmp[] = $v;
        //     }
        //
        //     self::$__breadcrumb = $arrTmp;
        //
        //     return;
        // }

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
        $views = explode('/', $viewFile);

        // load template
        $template = self::$__templateEngine->loadTemplate(ucfirst($views[0]) . DS . $views[1] . VIEW_EXT);
        // render template
        if ($output) {
            echo $template->render($viewData);
            return;
        }

        return $template->render($viewData);
    }

    /**
     * Render output for controllers' function
     * with auto identify template by function name.
     * @param  array  $viewData - View variable.
     * @return string   - Output result. @see VSView::__doOutput().
     */
    public function make($viewData = array(), $output = true)
    {
        $trace     = debug_backtrace();
        $className = $trace[1]['class'];
        if (strpos($className, CONTROLLER) === false) {
            throw new VSException('The View should access from the Controller');
        }
        $functionName = $trace[1]['function'];
        $removes      = array('get', 'post');
        foreach ($removes as $key => $value) {
            $functionName = str_replace($value, '', $functionName);
        }
        $moduleName = VSModule::parse($className);
        return $this->__doOutput($moduleName, $functionName, $viewData, $output);
    }

    /**
     * Render output with specified custom template.
     * @param  string $viewFile - Template file path.
     * @param  array  $viewData - View variables.
     * @return string   - Output result. @see VSView::__doOutput().
     */
    public function render($viewFile, $viewData = array(), $output = true)
    {
        $path     = VSString::removeLast($viewFile, '/');
        $fileName = VSString::getLast($viewFile);

        return $this->__doOutput($path, $fileName, $viewData, $output);
    }

    /**
     * Add data into view template with file setting
     * @param  string  $viewFile     relative path to file template
     * @param  array   $viewData     add data into view template
     * @param  string  $objectItemId object item id file data
     * @param  string  $objectType   objec type file data
     * @param  string  $fileType     file type
     * @param string $settingGroup setting group
     * @param  boolean $echo         mode return of view render function
     * @return string|void           return string(echo = false) or void (echo = true)
     * @author asmking <nguyen.nd@vietsol.net>
     */
    public function renderWithFile($viewFile, $viewData = array(), $objectItemId = '', $objectType = '', $fileType = 'image', $settingGroup = '', $echo = true)
    {
        VSException::deprecated(__METHOD__, 'VSView::render()');
    }

    private function __doOutput($moduleName, $functionName, $viewData, $output)
    {
        self::addGlobal('MODULE_URL', VSURL::base() . VSRequest::vs(0) . '/');
        self::addGlobal('MODULE_NAME', $moduleName);
        // Asslign Alert, this should be clone to make main handler empty
        self::addGlobal('ALERT', clone VSAlertHandler::getInstance());

        // Adding breadcrumb
        self::addGlobal('BREADCRUMB', self::$__breadcrumb);
        // If title is empty, set default title
        if (empty(self::$__title) && defined('VS_VCMS')) {
            self::$__title = VSLanguagePublic::getInstance()->t('global_title', 'Viet Solution');
        }
        self::addGlobal('TITLE', self::$__title);
        // If title tag is empty, set default is title
        if (empty(self::$__titleTag)) {
            self::$__titleTag = self::$__title;
        }

        if (defined('VS_VCMS')) {
            if (intval(VSRequest::get('page')) > 1) {
                self::$__titleTag .= ' - ' . VSLanguagePublic::getInstance()->t('global_page', 'Trang') . ' ' . VSRequest::get('page');
                self::$__metaDescription .= ' - ' . VSLanguagePublic::getInstance()->t('global_page', 'Trang') . ' ' . VSRequest::get('page');
            }

            if ($output && VSSetting::s('seo_title_include_sitename', 1)) {
                self::$__titleTag .= ' | ' . VSLanguagePublic::getInstance()->t('global_title', 'Viet Solution');
            }

            self::addGlobal('META_DESCRIPTION', self::$__metaDescription);
            self::addGlobal('META_KEYWORD', self::$__metaKeyword);

            $canonicalDomain = VSSetting::s('google_amp_canonical_domain', '');
            if (VSGoogleAmp::isValid() && !empty($canonicalDomain)) {
                $ampDomain         = VSSetting::s('google_amp_domain');
                self::$__ampURL    = self::$__canonical;
                self::$__canonical = str_replace($ampDomain, $canonicalDomain, self::$__canonical);
            }

            if (VSGoogleAmp::isEnabled()) {
                self::$__ampURL = str_replace(VSRequest::host(), VSGoogleAmp::host(), self::$__canonical);
            }

            self::addGlobal('CANONICAL', self::$__canonical);
            self::addGlobal('AMP_URL', self::$__ampURL);
        }

        self::addGlobal('TITLETAG', self::$__titleTag);
        if (VSPaging::getInstance()->hasBuilt()) {
            self::addGlobal('PAGING', VSPaging::getInstance()->setParameterString(
                VSURL::serialize(VSArray::removeKeys(VSRequest::get(), array('vs', 'page')))
            ));
        }

        if (!defined('VS_INSTALL')) {
            if (VSSetting::s('facebook_enable_open_graph', 0)) {
                $og = VSFacebookOpenGraph::getInstance();
                if ($og->isEmptyURL()) {
                    $og->setURL(self::$__canonical);
                }

                if ($og->isEmptyTitle()) {
                    $og->setTitle(self::$__titleTag);
                }

                if ($og->isEmptyDescription()) {
                    $og->setDescription(self::$__metaDescription);
                }

                self::addGlobal('OPEN_GRAPH', $og);
            }

            // Inject final process
            $requestName   = empty(VSRequest::vs(0)) ? $moduleName : VSRequest::vs(0);
            $requestModule = VSVirtual::translateModule($requestName);

            $controllerName = VSController::parse($requestModule);
            $controller = VSLoad::getInstance()->get($controllerName);

            // Add output condition to prevent render function keep calling finalize hooks.
            if ($output && $controller instanceof VSController) {
                $controller->finalize();
            }

            VSFileHandler::load();
        }

        if (defined('VS_VCMS') && !empty($moduleName) && !empty($functionName)) {
            // Translate module name if this request is in virutal app
            $moduleName = VSVirtual::getInstance()->translateView($moduleName, $functionName);
        }

        // Load template
        $template = self::$__templateEngine->loadTemplate(ucfirst($moduleName) . DS . $functionName . VIEW_EXT);
        // Render template
        $result = $template->render($viewData);

        if ($output) {
            if (defined('VS_VCMS')) {
                if (VSSetting::s('seo_minify_html', 0)) {
                    $result = VSHTML::minify($result);
                }

                if (empty(VSSetting::s('cache_html_enable', 0))) {
                    $result .= VSAdmin::getPublicBarHTML();
                }
            }

            echo $result;
            return;
        }

        return $result;
    }

    /**
     * Render output with specified custom template.
     * @param  string $viewFile - Template file path.
     * @param  array  $viewData - View variables.
     * @return string   - Output result. @see VSView::__doOutput().
     */
    public function pureRender($viewFile, $viewData = array(), $output = true)
    {
        $moduleName   = VSString::removeLast($viewFile, '/');
        $functionName = VSString::getLast($viewFile);

        self::addGlobal('MODULE_URL', VSURL::base() . VSRequest::vs(0) . '/');
        self::addGlobal('MODULE_NAME', $moduleName);

        // If title is empty, set default title
        if (empty(self::$__title) && defined('VS_VCMS')) {
            self::$__title = VSLanguagePublic::getInstance()->t('global_title', 'Viet Solution');
        }
        self::addGlobal('TITLE', self::$__title);
        // If title tag is empty, set default is title
        if (empty(self::$__titleTag)) {
            self::$__titleTag = self::$__title;
        }

        if (defined('VS_VCMS')) {
            if (intval(VSRequest::get('page')) > 1) {
                self::$__titleTag .= ' - ' . VSLanguagePublic::getInstance()->t('global_page', 'Trang') . ' ' . VSRequest::get('page');
                self::$__metaDescription .= ' - ' . VSLanguagePublic::getInstance()->t('global_page', 'Trang') . ' ' . VSRequest::get('page');
            }

            if (VSSetting::s('seo_title_include_sitename', 1)) {
                self::$__titleTag .= ' | ' . VSLanguagePublic::getInstance()->t('global_title', 'Viet Solution');
            }

            self::addGlobal('META_DESCRIPTION', self::$__metaDescription);
            self::addGlobal('META_KEYWORD', self::$__metaKeyword);
            self::addGlobal('CANONICAL', self::$__canonical);
        }

        self::addGlobal('TITLETAG', self::$__titleTag);

        if (!defined('VS_INSTALL') && !empty($moduleName) && !empty($functionName)) {
            // Translate module name if this request is in virutal app
            $moduleName = VSVirtual::getInstance()->translateView($moduleName, $functionName);
        }

        // Load all requested files
        $fileHandler = VSFileHandler::load();

        // Load template
        $template = self::$__templateEngine->loadTemplate(ucfirst($moduleName) . DS . $functionName . VIEW_EXT);
        // Render template
        $result = $template->render($viewData);

        if ($output) {
            echo $result;
            return;
        }

        return $result;
    }
}
