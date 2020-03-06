<?php
/**
 * Class VSMenuJsonCacheEntity
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMenuJsonCacheEntity extends VSEntity {
    public $id = 0;
    public $parentId = 0;
    public $level = 0;
    public $moduleSlug = '';
    public $path = '';
    public $title = '';
    public $target = '';
    public $left = 0;
    public $right = 0;
    public $objectType = '';
    public $objectId = 0;
    public $_object = null;
    public $items = [];

    public function addItem($item = null) {
        $this->items[] = $item;
        return $this;
    }
    
    /**
     * The get and set id function for this object to make overwrite method of VSEntity
     * @param  integer $id
     */
    public function setId($id = 0) {
        return $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }

    public function getModuleName() {
        return 'Menu';
    }

    public function hasChildren() {
        return !$this->isLeaf();
    }

    public function isLeaf() {
        return $this->getRight() == ($this->getLeft() + 1);
    }

    /**
     * Getting object of menu, in somecase to access its data.
     * @return instance of VSEntity - object linked by menu.
     */
    public function object()
    {
        if ($this->_object instanceof VSEntity) {
            return $this->_object;
        }

        try {
            $objectType = $this->getObjectType();
            // Special case
            if ($objectType == 'CustomLink') {
                $modelName = 'VSMenuModel';
                $menuModel = VSModel::load($modelName);
                $model     = VSModel::load($menuModel, 'VSMenuCustomLinkModel');
            } else {
                $modelName = VS . ucfirst($objectType) . MODEL;
                $model     = VSModel::load($modelName);
            }

            $item          = $model->getItem($this->getObjectId(), true);
            $this->_object = $item;
        } catch (VSException $e) {return null;}

        return $this->_object;
    }

    public function init($data = [], $prefix = '') {
        $this->setId($data['id']);
        $this->setParentId($data['parentId']);
        $this->setLevel($data['level']);
        $this->setModuleSlug($data['moduleSlug']);
        $this->setPath($data['path']);
        $this->setTitle($data['title']);
        $this->setTarget($data['target']);
        $this->setLeft($data['left']);
        $this->setRight($data['right']);
        $this->setObjectType($data['objectType']);
        if(isset($data['objectId'])) $this->setObjectId($data['objectId']);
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
