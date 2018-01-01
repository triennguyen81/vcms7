<?php
/**
 * Class VSArray
 * Contain all method for array processing.
 * @category Library
 * @package Array
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSArrayObject extends ArrayObject
{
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

    public function __construct($input = array(), $flag = 0, $iteratorClass = "ArrayIterator")
    {
        parent::__construct($input, $flag, $iteratorClass);
    }

    /**
     * Create an array object.
     * @param  array  $input
     * @return VSArrayObject
     * @see http://php.net/manual/en/arrayobject.construct.php
     */
    public static function create($input = array(), $flag = 0, $iteratorClass = "ArrayIterator") {
        $arrayObject = new self($input, $flag, $iteratorClass);

        return $arrayObject;
    }
}
