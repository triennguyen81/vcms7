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
    private $__css = null;

    private function __construct() {
        $this->__css = new Minify\CSS();
    }

    public static function flush() {
        self::$__instance = null;
    }

    public static function getInstance() {
        if(null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public static function add($content = '') {
        $cssMinify = self::getInstance();
        $cssMinify->__css->add($content);

        return $cssMinify;
    }

    public static function getContent() {
        $cssMinify = self::getInstance();
        return $cssMinify->__css->minify();
    }

    public static function createFile($path = '') {
        $cssMinify = self::getInstance();
        $cssMinify->__css->minify($path);
    }
}
