<?php
/**
 * Class VSUrl
 * @category Module
 * @package Url
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSUrl
{
    public static function parametersToString($params = array()) {
        $paramStrings = array();
        foreach($params as $param => $value) {
            $paramStrings[] = $param."=".$value;
        }

        return VSString::implode("&", $paramStrings);
    }

    public static function base()
    {
        $baseURL = BASE_URL;

        if (!defined("VS_ADMIN")) {
            $language = VSLanguagePublic::getInstance()->getLanguage();
            if (!$language->isDefault()) {
                $baseURL .= $language->getCode() . SLASH;
            }
        }

        return $baseURL;
    }
}
