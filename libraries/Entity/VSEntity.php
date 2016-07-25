<?php
/**
 * Class VSEntity
 * This class is kind of virtual object. It create object base on database schema
 * and its data. Database field will become object properties. It also can generate
 * data mapping data appropriate with database schema. This can be considered as
 * as a data bridge for database schema and model. Using this is easier to process
 * & control input/output, validate data and well encapsulation.
 * @category Library
 * @package Entity
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */

class VSEntity
{
    protected $_id               = null;
    private $__moduleName        = "";
    protected $_multipleCategory = false;
    protected $_categoryIds      = array();
    protected $_categories       = array();

    private static $__instance = null;
    private $__vars            = array();

    private $__fieldPrefix = "";

    /**
     * List of column name mapped from database
     * @var array - key is field_name in table,
     * value is title case FieldName without space.
     */
    private $__columns = array();

    /**
     * Stored as object properties mapped from FieldName.
     * @var array - key is property name,
     * value is datatype as string, boolean, number
     */
    private $__properties = array();

    /**
     * Bind properties and their values to XML document.
     * @param  SimpleXMLElement $xml - XML node want to bind data.
     */
    public function bindXML(SimpleXMLElement $xml) {
        foreach($this->__vars as $key => $value) {
            $xml->addChild(lcfirst($key),$value);
        }
    }

    /**
     * Check if entity is in category.
     * @param  integer $categoryId - Id of category to check.
     * @return boolean
     */
    public function isInCategory($categoryId = 0)
    {
        if (in_array($categoryId, $this->_categoryIds)) {
            return true;
        }

        return false;
    }

    public function addCategory($category)
    {
        if (empty($category)) {
            return;
        }

        $this->_categories[$category->getId()] = $category;
        $this->_categoryIds[]                  = $category->getId();
    }

    public function addCategories($categories = array())
    {
        if (!$this->_multipleCategory || !is_array($categories)) {
            return;
        }

        $this->_categories  = $categories + $this->_categories;
        $this->_categoryIds = array_merge(array_keys($categories), $this->_categoryIds);
    }

    public function getFirstCategoryId()
    {
        if (!$this->_multipleCategory || empty($this->_categoryIds)) {
            return;
        }

        return reset($this->_categoryIds);
    }

    public function getLastCategoryId()
    {
        if (!$this->_multipleCategory || empty($this->_categoryIds)) {
            return;
        }

        return end($this->_categoryIds);
    }

    public function addCategoryIds($ids = array())
    {
        if (!$this->_multipleCategory || !is_array($ids)) {
            return;
        }

        $this->_categoryIds = array_merge($ids, $this->_categoryIds);
    }

    public function hasMultipleCategories()
    {
        return $this->_multipleCategory;
    }

    public function setModuleName($name)
    {
        $this->__moduleName = $name;
    }

    public function getModuleName()
    {
        return $this->__moduleName;
    }

    /**
     * Check if entity has a field
     * @param $fieldName (string) - column name in database
     * @return boolean
     */
    public function hasField($fieldName = "")
    {
        $fieldName = $this->__fieldPrefix . "_" . strtolower($fieldName);
        if (isset($this->__columns[$fieldName])) {
            return true;
        }

        return false;
    }

    /**
     * Get public real path of entity
     * @return string - The public real path of entity.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getRealPath()
    {
        $path       = VSPath::getInstance();
        $actionName = $path->getActionName();
        // Identify module name
        $moduleName = "";
        if (defined('VS_ADMIN')) {
            if (VSVirtual::getInstance()->isInVirtualApp()) {
                $moduleName = VSVirtual::getInstance()->getModuleName();
            }
        } elseif ($this->hasField('virtual')) {
            $moduleName = $this->getVirtual();
        }

        if (empty($moduleName)) {
            $moduleName = $this->getModuleName();
        }

        $realPath = strtolower($moduleName) . "/" . $actionName . "/" . $this->getId();

        return $realPath;
    }

    public function getItemSlug($returnModuleSlug = true)
    {
        return VSPath::getInstance()->getItemSlug($this, $returnModuleSlug);
    }

    private function __setModuleName($moduleName = "")
    {
        $this->__moduleName = $moduleName;
    }

    private function __setFieldPrefix($fieldPrefix = '')
    {
        $this->__fieldPrefix = $fieldPrefix;
    }

    private function __setProperties($properties = array())
    {
        $this->__properties = $properties;
    }

    private function __setColumns($columns = array())
    {
        $this->__columns = $columns;
    }

    public function getId()
    {
        return $this->_id;
    }

    public function setId($value)
    {
        $this->_id = (int) $value;
    }

    public function __call($method, $args)
    {
        return $this->processCall($method, $args);
    }

    public function processCall($method, $args)
    {
        $property = substr($method, 3);
        // Identify the declared property in child class
        $propertyName = '_' . lcfirst($property);

        if (substr($method, 0, 3) == 'get') {
            // Priority setting to declared property in child class
            if (isset($this->$propertyName)) {
                return $this->$propertyName;
            }

            if (!isset($this->__vars[$property])) {
                return null;
            }

            return $this->__vars[$property];
        }
        if (substr($method, 0, 3) == 'set') {
            if (isset($this->$propertyName)) {
                if ($this->__properties[$property] == 'number') {
                    $this->$propertyName = intval($args[0]);
                } elseif ($this->__properties[$property] == 'bool') {
                    $setVal = 0;
                    if (!empty($args[0])) {
                        $setVal = 1;
                    }

                    $this->$propertyName = $setVal;
                } else {
                    $this->$propertyName = strval($args[0]);
                }

                return;
            }

            if ($this->__properties[$property] == 'number') {
                $this->__vars[$property] = intval($args[0]);
            } elseif ($this->__properties[$property] == 'bool') {
                $setVal = 0;
                if (!empty($args[0])) {
                    $setVal = 1;
                }

                $this->__vars[$property] = $setVal;
            } else {
                $this->__vars[$property] = strval($args[0]);
            }
        }
    }

    /**
     * Init entity with data (usually data pulled from database).
     * @param $data (array) - Dataset with field => value.
     * @return VSEntity or inherited class.
     */
    public function init($data = array())
    {
        $this->__vars = array();

        foreach ($this->__columns as $k => $v) {
            if (isset($data[$k])) {
                $this->{'set' . $v}($data[$k]);
            }
        }

        return $this;
    }

    /**
     * Fill values from entity's properties to fields of database. Usually using for preparing data to insert, update to database.
     * @return array of data match with fields in table data that this entity mapped.
     */
    public function getMappingData()
    {
        $mappingData      = array();
        $ignoreProperties = array('Id', 'CreatedAt', 'UpdatedAt');
        foreach ($this->__columns as $k => $v) {
            if (in_array($v, $ignoreProperties)) {
                continue;
            }

            // Identify the declared property in child class
            $propertyName = '_' . lcfirst($v);
            // Priority setting to declared property in child class
            if (!empty($this->$propertyName)) {
                $mappingData[$k] = $this->$propertyName;
                continue;
            }

            if (!isset($this->__vars[$v])) {
                continue;
            }
            if (!is_null($this->__vars[$v])) {
                $mappingData[$k] = $this->__vars[$v];
            }
        }
        return $mappingData;
    }

    /**
     * Get entity name from entity path.
     * @param $entityPath (string) - path to entity.
     * @return string - name of entity.
     */
    public function getEntityName($entityPath = "")
    {
        $parts      = explode(DS, $entityPath);
        $fileName   = end($parts);
        $entityName = strstr($fileName, ".", true);

        return $entityName;
    }

    /**
     * Parse a class name to entity name.
     * @param $className (string) - a class name want to parse.
     * @return string - Name of entity.
     */
    public static function parse($className = "")
    {
        if (strpos($className, ENTITY) !== false) {
            return $className;
        }

        $entityName = str_replace(array(CONTROLLER, MODEL, BACKEND, FRONTEND), '', $className) . ENTITY;

        return $entityName;
    }

    /**
     * Get entity path.
     * @param $className (string) - Name of class to identify its entity.
     * @return string - Path to entity include file name.
     */
    public static function getEntityPath($className = "")
    {
        $entityName = self::parse($className);

        $reflector = new ReflectionClass($className);

        // First check if entity is in same folder with model called it
        $callerPath = VSDir::getPath($reflector->getFileName());
        $entityPath = $callerPath . DS . $entityName . PHP_EXT;

        if (file_exists($entityPath)) {
            return $entityPath;
        }

        // If not, check if entity is in same folder with parent model
        $parentClass = $reflector->getParentClass();
        $parentPath  = VSDir::getPath($parentClass->getFileName());
        $entityPath  = $parentPath . DS . $entityName . PHP_EXT;
        if (file_exists($entityPath)) {
            return $entityPath;
        }

        // Still not exists? Just gen VSEntity
        return VS_LIBS_PATH . ENTITY . DS . VS . ENTITY . PHP_EXT;
    }

    /**
     * Loading entity.
     * @param $object - Object inherit VSModel.
     * @return object - entity object.
     */
    public function load($object)
    {
        // Object must be passed to load entity
        if (!is_object($object)) {
            throw new Exception(__METHOD__ . " - Object must be specifed to load entity");
        }

        if (!$object instanceof VSModel) {
            throw new Exception(__METHOD__ . " - Object must be instance of VSModel to load entity");
        }

        // Getting entity path
        $callerClass = get_class($object);
        $entityPath  = $this->getEntityPath($callerClass);
        $entityClass = $this->getEntityName($entityPath);

        $entity = clone VSLoad::getInstance()->load($entityClass, $entityPath);

        $fieldMeta   = $object->getColumns();
        $fieldPrefix = str_replace(TABLE_PREFIX, "", $object->getTableName());
        $columns     = array();
        $properties  = array();
        foreach ($fieldMeta as $field => $dataType) {
            $type = "string";
            if ($dataType == 'tinyint(1)') {
                $type = "bool";
            } elseif (strpos($dataType, 'int') !== false) {
                $type = "number";
            }

            $propertyName              = str_replace($fieldPrefix, "", $field);
            $propertyName              = str_replace(" ", "", ucwords(str_replace("_", " ", $propertyName)));
            $properties[$propertyName] = $type;
            $columns[$field]           = $propertyName;
        }
        $entity->__setFieldPrefix($fieldPrefix);
        $entity->__setColumns($columns);
        $entity->__setProperties($properties);
        $moduleName = VSModule::parse($callerClass);
        $entity->__setModuleName($moduleName);

        if ($object->hasMultipleCategories()) {
            $entity->_multipleCategory = true;
        }

        return $entity;
    }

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

}
