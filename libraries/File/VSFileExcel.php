<?php
/**
 * Class VSExcel
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once VS_VENDOR_PATH . 'Excel' . DS . 'PHPExcel' . PHP_EXT;

class VSFileExcel {
    private $__excel = null;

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
        parent::__construct();
    }

    public static function read($path = "") {
        $reader = PHPExcel_IOFactory::createReader('Excel2007');
        return $reader->load($path);
    }
}
