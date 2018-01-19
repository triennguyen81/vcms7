<?php
/**
 * Class VSGoogleAmp
 * @category Module
 * @package Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Google 1.0
 */

require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'ListenerAcceptorInterface.php';
require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'EmitterInterface.php';
require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'ListenerInterface.php';
require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'CallbackListener.php';
require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'Emitter.php';
require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'EventInterface.php';
require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'AbstractEvent.php';
require_once VS_VENDOR_PATH.'event'.DS.'src'.DS.'Event.php';
require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'AmpConverter.php';
require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Environment.php';
require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'ElementInterface.php';
require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Element.php';
require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Converter'.DS.'ConverterInterface.php';
require_once VS_VENDOR_PATH.'html-to-amp'.DS.'src'.DS.'Converter'.DS.'ImageConverter.php';

use Predmond\HtmlToAmp\{Environment,AmpConverter};

class VSGoogleAmp {
    public static function convertHTML($html = '') {
        $converter = new AmpConverter();
        return $converter->convert($html);
    }
    /**
     * Get AMP theme.
     * @return string - Name of folder contain AMP theme.
     */
    public static function getTheme() {
        return VSSetting::s('google_amp_theme','amp');
    }

    /**
     * Retrieve AMP host.
     * @return string - AMP host name (or domain)
     */
    public static function host() {
        return empty(VSSetting::s('google_amp_domain'))?VSRequest::host():VSSetting::s('google_amp_domain');
    }

    /**
     * Check if AMP is enabled. This may use for non AMP domain to define AMP URL.
     * @return boolean
     */
    public static function isEnabled() {
        return !empty(VSSetting::s('google_amp_enabled', 0));
    }

    /**
     * Check if application is valid running AMP, it also can check if site is running AMP Application.
     * @return boolean
     */
    public static function isValid() {
        $host = VSRequest::host();
        $ampHost = VSSetting::s('google_amp_domain');

        if(empty(VSSetting::s('google_amp_enabled', 0))
        || empty($ampHost) || $host != $ampHost) return false;

        return true;
    }
}
