<?php
/**
 * Class VSURL
 * Contain method handling URL.
 * @category Module
 * @package URL
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.3
 */

class VSURL
{
    public static function serializeArray($param = "", $array = array()) {
        $array = VSArray::removeNull($array);
        $paramStrings = array();
        foreach($array as $value) {
            $paramStrings[] = $param."[]=".$value;
        }

        return VSString::implode("&", $paramStrings);
    }

    public static function serialize($params = array()) {
        $params = VSArray::removeNull($params);

        $paramStrings = array();
        foreach($params as $param => $value) {
            if(is_array($value)) {
                $paramStrings[] = self::serializeArray($param,$value);
                continue;
            }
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
                $baseURL .= $language->getCode() . "/";
            }
            return $baseURL;
        }

        return $baseURL.BASE_ADMIN."?vs=";
    }
}
