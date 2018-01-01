<?php
/**
 * Class VSEventHandler
 * @category Library
 * @package Event
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.4
 */

class VSEventHandler {
    public static $lang = null;

    public function __construct() {
        self::$lang = VSLanguage::loadLanguage();
    }
}
