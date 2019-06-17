<?php
/**
 * Class VSCSS
 * @category Library
 * @package CSS
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSCSS {
    private static $__instance = null;
    private $__files = [];
    private $__criticalFiles = [];
    private $__isMinified = false;
    private $__isDisplayCritical = false;

    public static function isDisplayCritical() {
        $css = self::getInstance();

        return $css->__isDisplayCritical;
    }

    public static function setIsDisplayCritical($isDisplay = true) {
        $css = self::getInstance();
        $css->__isDisplayCritical = $isDisplay;

        return $css;
    }

    public static function createFile($filePath = '') {
        if(empty($filePath)) return;

        $css = self::getInstance();
        foreach ($css->__files as $file) {
            VSMinifyCSS::add($file);
        }

        VSMinifyCSS::createFile($filePath);
        VSMinifyCSS::flush();
        $css->__files = [];

        return $css;
    }

    public static function isMinified() {
        $css = self::getInstance();

        return $css->__isMinified;
    }

    public static function init() {
        return self::getInstance();
    }

    private function __construct() {
        $this->__isMinified = empty(VSSetting::s('seo_minify_css', 0))?false:true;
        $this->__isDisplayCritical = empty(VSSetting::s('seo_display_critical_css', 0))?false:true;
    }

    public static function getInstance() {
        if(null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public static function displayCritical() {
        $css = self::getInstance();
        if(!$css->isDisplayCritical()) return;

        foreach($css->__criticalFiles as $file) {
            VSMinifyCSS::add($file);
        }

        echo '<style>'.str_replace('../', '', VSMinifyCSS::getContent()).'</style>';
        VSMinifyCSS::flush();
    }

    public static function addCritical($filePath) {
        $css = self::getInstance();

        if(!VSFile::exists($filePath)) {
            $css->setIsDisplayCritical(false);
            return $css;
        }

        $css->setIsDisplayCritical();
        $css->__criticalFiles[] = $filePath;

        return $css;
    }

    public static function add($filePath) {
        $css = self::getInstance();

        $css->__files[] = $filePath;

        return $css;
    }

    public static function minify() {

    }
}
