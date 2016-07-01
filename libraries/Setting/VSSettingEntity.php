<?php
/**
 * Class VSSettingEntity
 */

class VSSettingEntity extends VSEntity
{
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

    public function getKeyHumanize()
    {
        return VSString::convertDataKey2Humanize($this->getKey());
    }
}
