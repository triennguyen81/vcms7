<?php
/**
 * Class VSProductOptionInputType
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSProductOptionInputType
{
    private static $__instance = null;

    const TEXTFIELD = 1;
    const TEXTAREA  = 2;
    const FILE      = 3;
    const DROPDOWN  = 4;
    const RADIO     = 5;
    const CHECKBOX  = 6;
    const MULTIPLE  = 7;
    const DATE      = 8;
    const DATETIME  = 9;
    const TIME      = 10;
    const TYPE      = array(
        self::TEXTFIELD => 'Text Field',
        self::TEXTAREA  => 'Text Area',
        self::FILE      => 'File',
        self::DROPDOWN  => 'Drop-down',
        self::RADIO     => 'Radio',
        self::CHECKBOX  => 'Checkbox',
        self::MULTIPLE  => 'Multiple Select',
        self::DATE      => 'Date',
        self::DATETIME  => 'Date & Time',
        self::TIME      => 'Time',
    );

    const GROUP = array(
        self::TEXTFIELD => 'text',
        self::TEXTAREA  => 'text',
        self::FILE      => 'file',
        self::DROPDOWN  => 'select',
        self::RADIO     => 'select',
        self::CHECKBOX  => 'select',
        self::MULTIPLE  => 'select',
        self::DATE      => 'date-time',
        self::DATETIME  => 'date-time',
        self::TIME      => 'date-time',
    );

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

    public function getGroup($value = 0)
    {
        return self::GROUP[$value];
    }

    public function sameGroup($value = 0)
    {
        // Identify group
        $group = self::GROUP[$value];

        $types = array();
        foreach (self::TYPE as $v => $name) {
            if (self::GROUP[$v] != $group) {
                continue;
            }

            $item    = new VSProductOptionInputTypeEntity($name, $v, $group);
            $types[] = $item;
        }

        return $types;
    }

    public function all()
    {
        $types = array();
        foreach (self::TYPE as $value => $name) {
            $group   = self::GROUP[$value];
            $item    = new VSProductOptionInputTypeEntity($name, $value, $group);
            $types[] = $item;
        }

        return $types;
    }
}

class VSProductOptionInputTypeEntity
{
    private $__name  = "";
    private $__value = 0;
    private $__group = "";

    public function group()
    {
        return $this->__group;
    }

    public function value()
    {
        return $this->__value;
    }

    public function name()
    {
        return $this->__name;
    }

    public function __construct($name = "", $value = "", $group = "")
    {
        $this->__name  = $name;
        $this->__value = $value;
        $this->__group = $group;
    }
}
