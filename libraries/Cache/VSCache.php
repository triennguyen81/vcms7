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

    private static $cacheStatus = 'disabled';

    private static $__liveTime = 3600; // In second
    private static $__path = VS_CACHE_PATH."html/";

    /**
     * Initialize for caching.
     */
    public static function init() {
        if(VSRequest::isPOST() || empty(VSSetting::s('global_html_cache',0))) return;
        // Start output buffering
        ob_start();
    }

    /**
     * Get key name.
     * @return string - Key name.
     */
    public static function getFilePath() {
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
    public static function save()
    {
        if(VSRequest::isPOST() || empty(VSSetting::s('global_html_cache',0))) return;

        $filePath = self::getFilePath();
        $savePath = self::$__path.$filePath;

        $dir = VSString::removeLast($savePath,"/");
        if (!VSDir::exists($dir)) {
            VSDir::create($dir);
        }

        $output = ob_get_contents();
        ob_end_flush();

        $output = gzcompress($output, 5);

        VSFile::write($savePath,$output);
    }

    public static function load()
    {
        if(VSRequest::isPOST() || empty(VSSetting::s('global_html_cache',0))) return;

        $filePath = self::getFilePath();
        $cachePath = self::$__path.$filePath;

        if(!VSFile::exists($cachePath)) return;

        $fileTime = filemtime($cachePath);
        if($fileTime < time()-self::$__liveTime) {
            unlink($cachePath);
            return;
        }

        $output = file_get_contents($cachePath);
        $output = gzuncompress($output);

        echo $output;
        exit();
    }
}
