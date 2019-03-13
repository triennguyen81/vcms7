<?php
/**
 * Class VSSeoBackendController
 * @category Module
 * @package Seo
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSeoPublicController extends VSControllerPublic
{
    private $__instance      = null;
    private $__cachePath     = VS_CACHE_PATH . 'sitemap/';
    private $__cacheLiveTime = 86400; // One day, in second

    /**
     * getInstance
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

        $this->model           = VSModel::load($this);
        $this->__cacheLiveTime = VSSetting::s('seo_xml_sitemap_cache_time', 86400);
    }

    public function sitemap()
    {
        $sitemapFile   = $this->request->vs(2);
        $fileExtension = VSString::getLast($sitemapFile, '.');

        $methodName = '__' . $fileExtension . 'Sitemap';
        if (!VSSystem::hasMethod($this, $methodName)) {
            $this->__sitemapError();
        }

        $fileName = VSString::getFirst($sitemapFile, '.');
        $this->$methodName($fileName);
    }

    private function __sitemapError()
    {
        VSResponse::headerCode(415);
        VSAlert::setError($this->lang->t('seo_sitemap_type_unsupported', 'Hệ thống không hỗ trợ loại sitemap mà bạn yêu cầu'));
        $this->view->render('Seo/sitemap.error');
        exit();
    }

    /**
     * Load sitemap from cache.
     * If there is no cache, just ignore so that other process can run.
     * Otherwise, exit after render the cache file.
     * @param  string $path - Path to load cache.
     */
    private function __loadCache($path = '')
    {
        if (!VSFile::exists($path)) {
            return;
        }

        // Remove cache if it's expired
        $fileTime = filemtime($path);
        if ($fileTime < time() - $this->__cacheLiveTime) {
            unlink($path);
            return;
        }

        $sitemapContent = gzuncompress(file_get_contents($path));
        VSResponse::xml($sitemapContent);
        exit();
    }

    private function __xmlSitemap($fileName = '')
    {
        // Getting if there is extension
        // Some general sitemap like tags or category need to specify the specific module
        // E.g. tag.article.xml
        $extend = VSString::removeLast(VSString::removeFirst($this->request->vs(2)));
        if ($extend == 'xml') {
            $extend = '';
        }

        // Identify sitemap cache path
        $languagePath     = VSLanguagePublic::getInstance()->getLanguage()->getItemSlug();
        $sitemapCachePath = $this->__cachePath
            . (empty($languagePath) ? '' : ($languagePath . '/'))
            . VSString::toLower($fileName);

        if (!empty($extend)) {
            $sitemapCachePath .= '.' . $extend;
        }

        $sitemapCachePath .= '.xml';
        // Load sitemap from cach
        $this->__loadCache($sitemapCachePath);

        // If there is no cache, generate sitemap
        // Identify module name by file name
        $moduleName = ucfirst($fileName);
        // If the module was not installed, display error
        if (!VSModule::checkInstall($moduleName)) {
            $this->__sitemapError();
        }

        // Load module module to retrieve data for sitemap
        $model = VSModel::load($moduleName);
        // The model of module must have getForSitemap function
        if (!VSSystem::hasMethod($model, 'getForSitemap')) {
            $this->__sitemapError();
        }

        $items = $model->getForSitemap();

        // Making priority
        $priority    = 0.7; // Default for all other content
        $setPriority = false;
        if ($fileName == 'menu') {
            $setPriority = true;
        } elseif ($fileName == 'tag') {
            $priority = 0.8;
        }

        // Generate sitemap content
        $xml = $this->view->render('Seo/sitemap.xml', array(
            'fileName'    => $fileName,
            'items'       => $items,
            'setPriority' => $setPriority,
            'priority'    => $priority,
            'extend'      => $extend,
        ), false);

        // Creating cache for later load
        $dir = VSString::removeLast($sitemapCachePath, '/');
        if (!VSDir::exists($dir)) {
            VSDir::create($dir);
        }

        VSFile::write($sitemapCachePath, gzcompress($xml, 5));

        // Response to client
        VSResponse::xml($xml);
    }
}
