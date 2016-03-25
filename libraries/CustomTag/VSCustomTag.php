<?php

class VSCustomTag
{
    protected static $__jsonPath = VS_CONFIG_PATH . 'customtags' . JSON_EXT;
    private static $__customTagPath = VS_THEME_PATH.'customtags'.DS;

    private static function __getTokenClass($class) {
        return VS.$class."TokenParser";
    }

    private static function __getNodeClass($class) {
        return VS.$class."Node";
    }

    public static function add(Twig_Environment $twig) {
        $customTags = VSJson::decode(self::$__jsonPath);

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
