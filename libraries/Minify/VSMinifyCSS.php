<?php
/**
 * Class VSMinifyCSS
 * Library for minify and combine HTML, CSS, Javascript.
 * @category Library
 * @package Minify
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 * @version 1.0
 */

use MatthiasMullie\Minify;

class VSMinifyCSS {
    private static $__instance = null;
    private static $__js = null;

    private function __construct() {
        $this->__js = new Minify\CSS();
    }

    public static function getInstance() {
        if(null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public static function add($content = '') {
        $jsMinify = self::getInstance();
        $jsMinify->__js->add($content);

        return $jsMinify;
    }

    public static function createFile($path = '') {
        $jsMinify = self::getInstance();
        $jsMinify->__js->minify($path);
    }
}
