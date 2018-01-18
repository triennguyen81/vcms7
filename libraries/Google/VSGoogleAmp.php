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

class VSGoogleAmp {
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
