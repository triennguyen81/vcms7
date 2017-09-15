<?php
/**
 * Class VSVirtualPublicModel
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */
class VSVirtualPublicModel extends VSVirtual
{
    private static $__instance = null;
    public $lang;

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
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public static function getByClass($className = '') {
        $virtual = self::getInstance();

        $data = $virtual->get(array(),array(
            $virtual->_fieldPrefix.'class' => $className,
            $virtual->_fieldPrefix.'status' => 1
        ));

        if(empty($data)) return false;

        $virtual = $virtual->parseEntity(current($data));

        return $virtual;
    }
}
