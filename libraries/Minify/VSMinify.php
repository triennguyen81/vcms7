<?php
/**
 * Class VSMinify
 * Library for minify and combine HTML, CSS, Javascript.
 * @category Library
 * @package Minify
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 * @version 1.0
 */

use MatthiasMullie\Minify;

class VSMinify {
    private static $__instance = null;
    private static $__js = null;
    private static $__css = null;

    private static function __getInstance() {
        if(null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance();
    }

    private static function __getJSInstance() {
        if(null === self::$__js) {
            self::$__js = new Minify\JS();
        }

        return self::$__js;
    }

    public static function addJS($content = '') {
        $js = self::__getJSInstance();
        $js->add($content);

        return self::__getInstance();
    }
}
