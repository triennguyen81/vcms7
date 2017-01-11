<?php
/**
 * Class VSAttributeType
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAttributeType {
    private static $__instance = null;

    const TEXT = 1;
    const NUMBER = 2;
    const TEXTAREA = 5;
    const RTE = 10;
    const YESNO = 15;
    const DROPDOWN = 20;
    const COLOR = 25;
    const IMAGE_LABEL = 30;
    const IMAGE = 35;
    const DOC = 45;
    const VIDEO = 50;

    const TYPE = array(
        self::TEXT => 'text',
        self::TEXTAREA => 'textarea',
        self::RTE => 'rte',
        self::YESNO => 'yesno',
        self::DROPDOWN => 'dropdown',
        self::COLOR => 'color',
        self::IMAGE => 'image',
        self::DOC => 'doc',
        self::VIDEO => 'video'
    );

    const HAS_ITEM = array(self::DROPDOWN, self::COLOR, self::IMAGE);
    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
    }

    public static function get($value = 0) {
        return self::TYPE[$value];
    }

    public static function all() {
        return self::TYPE;
    }
}
