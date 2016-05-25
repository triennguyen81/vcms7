<?php

class VSZip {
    private static $__instance = null;
    private static $__cachePath = VS_CACHE_PATH."zips".DS;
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

    public static function compress($zipFile = "",$files = array(),$flat=false) {
        if(!file_exists(self::$__cachePath)) {
            VSDir::create(self::$__cachePath);
        }
        
        $zipPath = self::$__cachePath.$zipFile;
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE)!==TRUE) {
            throw new VSException(__METHOD__." - Could not open zip file: ".$zipFile);
        }

        if($flat) $localDir = VSString::removeLast($zipFile);
        foreach($files as $file) {
            if($flat) {
                $localName = $localDir."/".VSString::getLast($file);
                $zip->addFile($file,$localName);
                continue;
            }

            $zip->addFile($file);
        }

        $zip->close();

        return $zipPath;
    }

    public function __construct()
    {
        if(!class_exists('ZipArchive')) {
            throw new VSException(__METHOD__." - Class ZipArchive does not exist, please install PHP Zip extension to use this library");
        }
    }
}
