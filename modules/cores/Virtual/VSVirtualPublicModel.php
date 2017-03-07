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

    public function getByClass($className = "") {
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'class' => $className,
            $this->_fieldPrefix.'status' => 1
        ));

        if(empty($data)) return false;
        
        $virtual = $this->parseEntity(current($data));

        return $virtual;
    }
}
