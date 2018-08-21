<?php
/**
 * Class VSOpCache
 * @category Library
 * @package OpCache
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

class VSOpCache {
    private static $__status = null;

    public static function reset() {
        return opcache_reset();
    }

    public static function status($getScript = true) {
        if(null === self::$__status) $__status = opcache_get_status($getScript);

        return $__status;
    }

    public static function isEnabled() {
        if(!VSSystem::hasFunction('opcache_get_status')) return false;

        $status = self::status();

        return $status['opcache_enabled'];
    }
}
