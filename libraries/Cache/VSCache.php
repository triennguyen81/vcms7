<?php
/**
 * Class VSCache
 * @category Library
 * @package Cache
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCache
{
    private static $__instance = null;

    private $__liveTime = 3600; // In second
    private $__path = VS_CACHE_PATH."html/";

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
        if(VSRequest::isPOST() || empty(VSSetting::s('cache_html_enable',0))) return;
        $this->__liveTime = intval(VSSetting::s('cache_live_time',3600));
        // Start output buffering
        ob_start();
    }

    /**
     * Get key name.
     * @return string - Key name.
     */
    public function getFilePath() {
        $keyName = VSRequest::vs();
        $keyName = empty($keyName)?'home':$keyName;
        $page = intval(VSRequest::get('page'));
        if($page > 1) {
            $keyName .= "-p-".$page;
        }

        return $keyName.".vsc";
    }

    /**
     * Save cache page.
     */
    public function save()
    {
        if($this->__liveTime < 1 || VSRequest::isPOST() || empty(VSSetting::s('cache_html_enable',0))) return;

        $filePath = $this->getFilePath();
        $savePath = $this->__path.$filePath;

        $dir = VSString::removeLast($savePath,"/");
        if (!VSDir::exists($dir)) {
            VSDir::create($dir);
        }

        $output = ob_get_contents();
        ob_end_flush();

        $output = gzcompress($output, 5);

        VSFile::write($savePath,$output);
    }

    public function load()
    {
        if($this->__liveTime < 1 || VSRequest::isPOST() || empty(VSSetting::s('cache_html_enable',0))) return;

        $filePath = $this->getFilePath();
        $cachePath = $this->__path.$filePath;

        if(!VSFile::exists($cachePath)) return;

        $fileTime = filemtime($cachePath);
        if($fileTime < time()-$this->__liveTime) {
            unlink($cachePath);
            return;
        }

        $output = file_get_contents($cachePath);
        $output = gzuncompress($output);

        if(VSRequest::vs(1) != 'rss') $output .= VSAdmin::getPublicBarHTML();

        echo $output;
        exit();
    }
}
