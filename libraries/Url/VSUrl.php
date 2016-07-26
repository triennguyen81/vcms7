<?php
/**
 * Class VSUrl
 */

class VSUrl
{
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
