<?php
/**
 * Class VSMenuJsonCacheEntity
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSMenuJsonCacheEntity {
    public $id = 0;
    public $level = 0;
    public $moduleSlug = "";
    public $path = "";
    public $title = "";
    public $target = "";
    public $left = 0;
    public $right = 0;

    public function init($data = array()) {
        $this->setId($data['id']);
        $this->setLevel($data['level']);
        $this->setModuleSlug($data['moduleSlug']);
        $this->setPath($data['path']);
        $this->setTitle($data['title']);
        $this->setTarget($data['target']);
        $this->setLeft($data['left']);
        $this->setRight($data['right']);
    }
    /**
     * Just php magic method.
     * @param  string $method - Name of called method.
     * @param  array $args   - List of arguments.
     * @return mixed
     */
    public function __call($method, $args)
    {
        return $this->__processCall($method, $args);
    }

    public function __processCall($method, $args)
    {
        $property = substr($method, 3);
        // Identify the declared property in child class
        $propertyName = lcfirst($property);

        /**
         * Method to get value of entity's property.
         */
        if (substr($method, 0, 3) == 'get') {
            // Priority setting to declared property in child class
            if (isset($this->$propertyName)) {
                return $this->$propertyName;
            }

            return null;
        }
        /**
         * Method to set value of entity's property.
         */
        if (substr($method, 0, 3) == 'set') {
            // Priority setting to declared property in child class
            if (isset($this->$propertyName)) {
                if (is_int($this->$propertyName)) {
                    $this->$propertyName = intval($args[0]);
                }
                else {
                    $this->$propertyName = strval($args[0]);
                }
            }
        }
    }
}
