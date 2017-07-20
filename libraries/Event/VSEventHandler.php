<?php
/**
 * Class VSEventHandler
 * @category Library
 * @package Event
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.4
 */

class VSEventHandler {
    public static $lang = null;
    public static $view = null;

    public function __construct() {
        self::$lang = VSLanguage::loadLanguage();
        self::$view = VSView::getInstance();
    }
}
