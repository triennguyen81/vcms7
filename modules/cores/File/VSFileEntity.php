<?php
/**
 * Class VSFileEntity
 */

class VSFileEntity extends VSEntity
{
    private $__lang;
    private static $__instance = null;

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

        $this->__lang = VSLanguageBackend::getInstance();
    }

    public function getSizeFormatBytes($precision = 2)
    {
        return VSFile::formatSize($this->getSize(), $precision);
    }
}
