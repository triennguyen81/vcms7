<?php
/**
 * Class VSUrl
 */
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Url' . PHP_EXT;

class VSUrl
{
    public static function base() {
        $baseURL = BASE_URL;

        if(!defined("VS_ADMIN")) {
            $language = VSLanguagePublic::getInstance()->getLanguage();
            if(!$language->isDefault()) {
                $baseURL .= $language->getCode().SLASH;
            }
        }

        return $baseURL;
    }

    public static function themeController($controlName, $themeName)
    {
        $url = ADMINCP_URL . 'theme/setting/' . $themeName . '/controller/' . $controlName . '/';

        return $url;
    }

    public static function makeFriendly($text)
    {
        $text = String::makeFriendlyUrl($text);

        return $text;
    }

    public static function category($inputData)
    {
        $url = VSSystem::getUrl() . 'category/' . trim($inputData['friendly_url']);

        return $url;
    }

    public static function tag($inputData)
    {
        $url = VSSystem::getUrl() . 'tag/' . trim($inputData['title']);

        return $url;
    }

    public static function post($inputData)
    {
        $url = VSSystem::getUrl() . 'post/' . trim($inputData['friendly_url']) . '.html';

        return $url;
    }
    public static function page($inputData)
    {
        $url = VSSystem::getUrl() . 'page/' . trim($inputData['friendly_url']) . '.html';

        return $url;
    }

}
