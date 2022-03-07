<?php
/**
 * Class VSCache
 * @category Library
 * @package Cache
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCache
{
    const PATH           = VS_CACHE_PATH . 'html' . DS;
    const FILE_EXTENSION = '.vsc';

    private static $__instance = null;

    private $__liveTime = 3600; // In second
    /**
     * Flag to ignore page caching
     *
     * @var boolean
     */
    private $__ignore = false;

    /**
     * Method to trigger ignore cache.
     *
     * @return void
     */
    public static function ignore() {
        $instance = self::getInstance();
        $instance->__ignore = true;
    }

    /**
     * Delete cache files by its path.
     * The path specified is relative path in VCMS HTML Cache path.
     * @param  string $filePath
     */
    public static function delete($filePath = '')
    {
        if (empty($filePath)) {
            return;
        }

        $cachePath = self::PATH . VSTheme::get().DS.$filePath.self::FILE_EXTENSION;
        if (VSFile::exists($cachePath)) {
            VSFile::unlink($cachePath);
        }

        // $ampCachePath = self::PATH.'amp'.DS.$filePath.self::FILE_EXTENSION;
        // if(VSGoogleAmp::isEnabled() && VSFile::exists($ampCachePath)) {
        //     VSFile::unlink($ampCachePath);
        // }
    }

    /**
     * Get key name.
     * @return string - Key name.
     */
    public function getFilePath()
    {
        $keyName = VSRequest::vs();
        $keyName = empty($keyName) ? 'home' : $keyName;
        $page    = intval(VSRequest::get('page'));
        if ($page > 1) {
            $keyName .= '-p-' . $page;
        }

        $path = $keyName . self::FILE_EXTENSION;
        $language = VSLanguagePublic::getInstance()->getLanguage();
        if(!$language->isDefault()) {
            $path = $language->getCode().DS.$path;
        }

        return $path;
    }

    /**
     * Save cache page.
     */
    public function save()
    {
        if ($this->__ignore || $this->__liveTime < 1 || VSRequest::isPOST() 
        || empty(VSSetting::s('cache_html_enable', 0))) {
            return;
        }
        
        // Global ingore configuration
        $cacheConfigPath = VS_LIBS_PATH.'Cache'.DS.'global.json';
        if(VSFile::exists($cacheConfigPath)) {
            $config = VSJson::decodeFile($cacheConfigPath);
            if(in_array(VSRequest::vs(1), $config['ignoreActions'])) return;
        }

        $requestModuleName = VSString::ucFirst(VSRequest::vs(0));
        if(!empty($requestModuleName)) {
            // Module ignore configuration
            $moduleName = VSVirtual::translateModule($requestModuleName);
            $modulePath = VSModule::getPath($moduleName);
            $moduleCacheConfigPath = $modulePath.'cache.json';
            if(VSFile::exists($moduleCacheConfigPath)) {
                $moduleConfig = VSJson::decodeFile($moduleCacheConfigPath);
                if(true === $moduleConfig['moduleIgnore']) return;
            }
        }

        $filePath = $this->getFilePath();
        // if(VSGoogleAmp::isValid()) {
        //     $filePath = 'amp'.DS.$filePath;
        // }

        $savePath = self::PATH.VSTheme::get().DS.$filePath;

        $dir = VSString::removeLast($savePath, '/');
        if (!VSDir::exists($dir)) {
            VSDir::create($dir);
        }

        $output = ob_get_contents();
        ob_end_flush();

        $output = gzcompress($output, 5);

        VSFile::write($savePath, $output);
    }

    public function load()
    {
        // ddd(null !== VSAdmin::getAuthenticated(), $this->__liveTime < 1 , VSRequest::isPOST() , empty(VSSetting::s('cache_html_enable', 0)));
        // Case that not load cache, return to normal process
        if (null !== VSAdmin::getAuthenticated()
        || $this->__liveTime < 1 || VSRequest::isPOST() || empty(VSSetting::s('cache_html_enable', 0))) {
            return;
        }
        
        $filePath  = $this->getFilePath();
        // if(VSGoogleAmp::isValid()) {
        //     $filePath = 'amp'.DS.$filePath;
        // }

        $cachePath = self::PATH .VSTheme::get().DS.$filePath;

        if (!VSFile::exists($cachePath)) {
            return;
        }

        $fileTime = filemtime($cachePath);
        if ($fileTime < time() - $this->__liveTime) {
            unlink($cachePath);
            return;
        }

        // Cache loading
        $output = file_get_contents($cachePath);
        $output = gzuncompress($output);

        $output .= VSAdmin::getPublicBarHTML();

        echo $output;
        exit();
    }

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
        if (VSRequest::isPOST() || empty(VSSetting::s('cache_html_enable', 0))) {
            return;
        }

        $this->__liveTime = intval(VSSetting::s('cache_live_time', 3600));
        // Start output buffering
        ob_start();
    }
}
