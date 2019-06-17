<?php
/**
 * Class VSObject
 * @category Library
 * @package Object
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Object 1.0
 */

class VSObject {
    private $__data = array();

    /**
     * Set magic method.
     * @param  string $name - Name of inaccessible property.
     * @return mixed
     */
    public function __set($name = '', $value = '')
    {
        // Identify the declared property in child class
        $propertyName = lcfirst($name);
        if(isset($this->$propertyName)) $this->$propertyName = $value;

        $this->__data[$name] = $value;

        return $this;
    }

    /**
     * Get magic method.
     * @param  string $name - Name of inaccessible property.
     * @return mixed
     */
    public function __get($name = '')
    {
        // Identify the declared property in child class
        $propertyName = '_' . lcfirst($name);
        if(isset($this->$propertyName)) return $this->$propertyName;
        if(isset($this->__data[$name])) return $this->__data[$name];

        return null;
    }
}
