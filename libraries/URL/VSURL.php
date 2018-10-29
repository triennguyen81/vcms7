<?php
/**
 * Class VSURL
 * Contain method handling URL.
 * @category Module
 * @package URL
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.3
 */

class VSURL
{
    private static $__baseURL = null;
    private static $__languageBase = null;

    public static function encode($url = '') {
        return urlencode($url);
    }

    public static function serializeArray($param = '', $array = [])
    {
        $array        = VSArray::removeNull($array);
        $paramStrings = [];
        foreach ($array as $key => $value) {
            if (VSString::valid($key)) {
                $paramStrings[] = $param . "[$key]=" . $value;
            } else {
                $paramStrings[] = $param . '[]=' . $value;
            }
        }

        return VSString::implode('&', $paramStrings);
    }

    /**
     * Serialize an array to string of URL.
     * @param  array  $params
     * @return string
     */
    public static function serialize($params = [])
    {
        $params       = VSArray::removeNull($params);
        $paramStrings = [];
        foreach ($params as $param => $value) {
            if (is_array($value)) {
                $paramStrings[] = self::serializeArray($param, $value);
                continue;
            }
            $paramStrings[] = $param . '=' . $value;
        }

        return VSString::implode('&', $paramStrings);
    }

    /**
     * Get admin base URL.
     * @return string
     */
    public static function baseAdmin()
    {
        return BASE_ADMIN_URL . '?vs=';
    }

    public static function root() {
        return BASE_URL;
    }

    /**
     * Get base URL. Depend on public or admin application, this method will return the appropirate base URL.
     * @return string
     */
    public static function base()
    {
        if(null === self::$__baseURL) {
            // If application is not admin, there should be language path included
            if (!defined('VS_ADMIN')) {
                self::$__baseURL = BASE_URL;

                if(null === self::$__languageBase) {
                    $language = VSLanguagePublic::getInstance()->getLanguage();
                    self::$__languageBase = $language->getCode();

                    if (!$language->isDefault()) {
                        self::$__baseURL .= self::$__languageBase . '/';
                    }
                }
            } else {
                self::$__baseURL = BASE_ADMIN_URL . '?vs=';
            }
        }

        return self::$__baseURL;
    }
}
