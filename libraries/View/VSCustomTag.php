<?php
/**
 * Class VSCustomTag
 * @category Library
 * @package View
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.1
 */

class VSCustomTag
{
    private static $__jsonName = 'customtags';
    private static $__customTagPath = VS_THEME_PATH.'customtags'.DS;

    private static function __getTokenClass($class) {
        return VS.$class."TokenParser";
    }

    private static function __getNodeClass($class) {
        return VS.$class."Node";
    }

    public static function add(Twig_Environment $twig) {
        $customTags = VSJson::decodeFile(self::$__jsonName);

        foreach($customTags as $tag => $class) {
            // Getting class
            $tokenClass = self::__getTokenclass($class);
            $nodeClass = self::__getNodeClass($class);
            // Require file
            require_once self::$__customTagPath.$tag.DS.$tokenClass.PHP_EXT;
            require_once self::$__customTagPath.$tag.DS.$nodeClass.PHP_EXT;

            $twig->addTokenParser(new $tokenClass());
        }
    }

}
