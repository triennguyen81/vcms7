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

    public static function isValid() {
        $host = VSRequest::host();
        $ampHost = VSSetting::s('google_amp_host');

        if(empty(VSSetting::s('google_amp_enabled', 0))
        || empty($ampHost) || $host != $ampHost) return false;

        return true;
    }
}
