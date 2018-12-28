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
 * @copyright 2004-2018 VCMS Group
 * @version 1.1.1
 */

class VSEntity
{
    /**
     * Entity id
     * @var integer
     */
    protected $_id = null;
    /**
     * Module name that entity belong to, just for identify module
     * @var string
     */
    private $__moduleName = '';
    /**
     * List of parent ids that entity belong to
     * @var array
     */
    protected $_parentIds = array();
    /**
     * List of parents that entity belong to, store instance of VSEntity
     * @var array
     */
    protected $_parents = array();

    private static $__instance = null;
    /**
     * Store value/data of entity's properties
     * @var array
     */
    private $__vars = array();
    /**
     * Database field prefix
     * @var string
     */
    private $__fieldPrefix = '';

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
     * Just store language slug for later use
     * @var string
     */
    private $__languageSlug = null;

    /**
     * Just store for later use
     * @var string
     */
    private $__itemSlug = null;

    /**
     * VSModel could not initialize VSLanguage in its constructor because VSLanguage extends this class.
     * Initialize in constructor will make error because of overload by recursion.
     * This why we declare private property here without double low hyphen and use get magic method to initialize it.
     * @var VSLanguage
     */
    private $lang = null;
    /**
     * Get magic method.
     * @param  string $name - Name of inaccessible property.
     * @return mixed
     */
    public function __get($name = '')
    {
        if ($name === 'lang') {
            if (null === $this->lang) {
                if (defined('VS_ADMIN')) {
                    $this->lang = VSLanguageBackend::getInstance();
                } else {
                    $this->lang = VSLanguagePublic::getInstance();
                }
            }
            return $this->lang;
        }
    }

    /**
     * Bind properties and their values to XML document.
     * @param  SimpleXMLElement $xml - XML node want to bind data.
     */
    public function bindXML(SimpleXMLElement $xml)
    {
        foreach ($this->__properties as $key => $value) {
            $xml->addChild(lcfirst($key), $this->{'get' . $key}());
        }
    }

    /**
     * Check if entity is child of a parent.
     * @param  integer $id - Id of parent to check.
     * @return boolean
     */
    public function childOf($id = 0)
    {
        if (in_array($id, $this->_parentIds)) {
            return true;
        }

        return false;
    }

    /**
     * Check if entity has parents.
     * @return boolean
     */
    public function hasParents()
    {
        return count($this->_parentIds) > 0;
    }

    /**
     * Get list of parent id.
     * @return array
     */
    public function parentIds()
    {
        return $this->_parentIds;
    }

    /**
     * Retrieve all parents of entity.
     * @return array
     */
    public function parents()
    {
        return $this->_parents;
    }

    /**
     * Add an object as parent of this entity.
     * @param  VSEntity $parent - Object to add as parent.
     */
    public function addParent(VSEntity $parent)
    {
        if (empty($parent)) {
            return;
        }

        $this->_parents[$parent->getId()]   = $parent;
        $this->_parentIds[$parent->getId()] = $parent->getId();
    }

    /**
     * Add multiple objects as this entity's parents.
     * @param  array $parents - List of VSEntity objects.
     */
    public function addParents($parents = array())
    {
        if (!is_array($parents)) {
            return false;
        }

        $this->_parents += $parents;
        $this->_parentIds += array_keys($parents);
        return true;
    }

    /**
     * Get first parent.
     * @return VSEntity
     */
    public function firstParent()
    {
        return reset($this->_parents);
    }

    /**
     * Get last parent.
     * @return VSEntity
     */
    public function lastParent()
    {
        return VSArray::last($this->_parents);
    }

    /**
     * Get id of first parent.
     * @return integer - Id of first parent.
     */
    public function firstParentId()
    {
        return VSArray::first($this->_parentIds);
    }

    /**
     * Get id of last parent.
     * @return integer - Id of last parent.
     */
    public function lastParentId()
    {
        return VSArray::last($this->_parentIds);
    }

    /**
     * Add ids of parents.
     * @param  array $ids - List of parents' ids.
     */
    public function addParentIds($ids = array())
    {
        $this->_parentIds = $ids + $this->_parentIds;
    }

    /**
     * Set module name that this entity belong to.
     * @param  string $name - Module name.
     */
    public function setModuleName($name = '')
    {
        $this->__moduleName = $name;
    }

    /**
     * Get name of module that this entity belong to.
     * @return string - Name of module.
     */
    public function getModuleName()
    {
        return $this->__moduleName;
    }

    /**
     * Check if entity has a field
     * @param $fieldName (string) - column name in database
     * @return boolean
     */
    public function hasField($fieldName = '')
    {
        $fieldName = $this->__fieldPrefix . '_' . strtolower($fieldName);
        if (isset($this->__columns[$fieldName])) {
            return true;
        }

        return false;
    }

    /**
     * Get public real path of entity, format of path is usually
     * modulename/detail/id
     * @return string
     */
    public function getRealPath()
    {
        $path       = VSPath::getInstance();
        $actionName = $path->getDetailActionName();
        // Identify module name
        $moduleName = '';
        if (defined('VS_ADMIN')) {
            // In back-end application, module name is identified as
            // virtual module if it's in virtual application
            if (VSVirtual::getInstance()->isInVirtualApp()) {
                $moduleName = VSVirtual::getInstance()->getModuleName();
            }
        } elseif ($this->hasField('virtual')) {
            // In front-end application, module name identify as virtual field
            $moduleName = $this->getVirtual();
        }

        if (empty($moduleName)) {
            // Module name is empty? Then it should be real module
            $moduleName = $this->getModuleName();
        }

        $realPath = strtolower($moduleName) . '/' . $actionName . '/' . $this->getId();

        return $realPath;
    }

    /**
     * Get slug of this entity, it's path to view this entity presentation
     * @param  boolean $returnModuleSlug - Wheter to return module slug if this
     * entity doesn't have alias.
     * @return mixed - If $returnModuleSlug is true, then always return string.
     * Else, return slug string or false if entity has no alias.
     * @see VSPath::getItemSlug()
     */
    public function getItemSlug($returnModuleSlug = true)
    {
        if(null !== $this->__itemSlug) return $this->__itemSlug;

        $this->__itemSlug = VSPath::getInstance()->getItemSlug($this, $returnModuleSlug);
        if(VSString::has($this->__itemSlug, 'http://')
        || VSString::has($this->__itemSlug, 'https://')) return $this->__itemSlug;
        
        if(defined('VS_VCMS') && null === $this->__languageSlug) {
            $this->__itemSlug = VSLanguagePublic::getInstance()->getLanguage()->getItemSlug().'/'.$this->__itemSlug;
        }

        $this->__itemSlug = trim($this->__itemSlug, '/');

        return $this->__itemSlug;
    }

    /**
     * Set the module name.
     * @param  string $moduleName
     */
    private function __setModuleName($moduleName = '')
    {
        $this->__moduleName = $moduleName;
    }

    /**
     * Set field prefix of data schema.
     * @param  string $fieldPrefix
     */
    private function __setFieldPrefix($fieldPrefix = '')
    {
        $this->__fieldPrefix = $fieldPrefix;
    }

    /**
     * Set properties of this entity. Using for calling magic method of this entity.
     * @param  array $properties
     */
    private function __setProperties($properties = array())
    {
        $this->__properties = $properties;
    }

    /**
     * Set columns of this entity. Just for data mapping.
     * @param  array $columns
     */
    private function __setColumns($columns = array())
    {
        $this->__columns = $columns;
    }

    /**
     * Get total likes of this entity
     * @return integer
     */
    public function getRateLike()
    {
        if (VSModule::checkInstall('Rate')) {
            return VSModel::load('Rate')->countLikeByObject($this->getModuleName(), $this->getId());
        }

        return 0;
    }

    /**
     * Check this entity has belong in rate wishlish
     * @return bool
     */
    public function inWishList()
    {
        if (VSModule::checkInstall('User') && VSModule::checkInstall('Rate')) {
            $user = VSModel::load('User')->getLoggedIn();
            if ($user instanceof VSUserEntity && $user->getId()) {
                return VSModel::load('Rate')->inWishList($user->getId(), $this->getModuleName(), $this->getId());
            }
        }

        return false;
    }

    /**
     * Get total user has rated point
     * @return [type] [description]
     */
    public function getTotalRatedPoint()
    {
        if (VSModule::checkInstall('Rate')) {
            return VSModel::load('Rate')->countRatedPoint($this->getModuleName(), $this->getId());
        }

        return 0;
    }

    /**
     * Get point average of this entity has rated
     * @return [type] [description]
     */
    public function getRatePointAverage()
    {
        if (VSModule::checkInstall('Rate')) {
            return VSModel::load('Rate')->getPointAverage($this->getModuleName(), $this->getId());
        }

        return 0;
    }

    /**
     * Get rate points of this entity
     * @param VSUserEntity $user User entity
     * @return integer
     */
    public function getRatePoint($user)
    {
        if (VSModule::checkInstall('Rate')) {
            $rate = VSModel::load('Rate')->getPoint($user, $this->getModuleName(), $this->getId());

            if ($rate === false) {
                return 0;
            }

            return $rate->getPoint();
        }

        return 0;
    }

    /**
     * Get id of this entity.
     * @return integer
     */
    public function getId()
    {
        return $this->_id;
    }

    /**
     * Set this entity id.
     * @param  integer $value
     */
    public function setId($value = 0)
    {
        $this->_id = (int) $value;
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

    private function __processCall($method, $args)
    {
        $property = substr($method, 3);
        // Identify the declared property in child class
        $propertyName = '_' . lcfirst($property);
        $methodType   = substr($method, 0, 3);
        /**
         * Method to get value of entity's property.
         */
        if ($methodType == 'get') {
            // Priority setting to declared property in child class
            if (isset($this->$propertyName)) {
                return $this->$propertyName;
            }

            if (!isset($this->__vars[$property])) {
                return null;
            }

            return $this->__vars[$property];
        }
        /**
         * Method to set value of entity's property.
         */
        if ($methodType == 'set') {
            // Priority setting to declared property in child class
            if (isset($this->$propertyName)) {
                if ($this->__properties[$property] == 'number') {
                    $this->$propertyName = intval($args[0]);
                    return;
                }

                $this->$propertyName = strval($args[0]);
                return;
            }

            if (isset($this->__properties[$property])
                && $this->__properties[$property] == 'number') {
                $this->__vars[$property] = intval($args[0]);
                return;
            }

            if (!is_object($args[0])) {
                $this->__vars[$property] = strval($args[0]);
                return;
            }

            $this->__vars[$property] = $args[0];
            return;
        }
    }

    /**
     * Init entity with data (usually data pulled from database).
     * @param $data (array) - Dataset with field => value.
     * @return VSEntity or inherited class.
     */
    public function init($data = array(), $fieldPrefix = '')
    {
        $this->__vars = array();

        foreach ($this->__columns as $k => $v) {
            $field = VSString::replace($k, $fieldPrefix);
            if (!isset($data[$field])) {
                continue;
            }

            $this->{'set' . $v}($data[$field]);
        }

        return $this;
    }

    /**
     * Output entity's data to array.
     * @param  boolean $ignoreId - Flag to ignore id.
     * @return array
     */
    public function toArray($ignoreId = false)
    {
        $data = array();

        if (false === $ignoreId) {
            $data['id'] = $this->_id;
        }

        foreach ($this->__vars as $field => $value) {
            $data[lcfirst($field)] = $value;
        }

        return $data;
    }

    /**
     * Fill values from entity's properties to fields of database. Usually using for preparing data to insert, update to database.
     * @return array of data match with fields in table data that this entity mapped.
     */
    public function getMappingData()
    {
        $mappingData      = array();
        $ignoreProperties = array('Id', 'UpdatedAt');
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
    public function getEntityName($entityPath = '')
    {
        $parts      = explode(DS, $entityPath);
        $fileName   = end($parts);
        $entityName = strstr($fileName, '.', true);

        return $entityName;
    }

    /**
     * Parse a class name to entity name.
     * @param $className (string) - a class name want to parse.
     * @return string - Name of entity.
     */
    public static function parse($className = '')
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
    public static function getEntityPath($className = '')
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
            throw new VSException(__METHOD__ . ' - Object must be specifed to load entity');
        }

        if (!$object instanceof VSModel) {
            throw new VSException(__METHOD__ . ' - Object must be instance of VSModel to load entity');
        }

        // Getting entity path
        $callerClass = get_class($object);
        $entityPath  = $this->getEntityPath($callerClass);
        $entityClass = $this->getEntityName($entityPath);

        $entity = clone VSLoad::getInstance()->load($entityClass, $entityPath);

        $fieldMeta   = $object->getColumns();
        $fieldPrefix = str_replace(TABLE_PREFIX, '', $object->getTableName());
        $columns     = array();
        $properties  = array();
        foreach ($fieldMeta as $field => $dataType) {
            $type = 'string';
            // if ($dataType == 'tinyint(1)') {
            //     $type = 'bool';
            // } else
            if (strpos($dataType, 'int') !== false) {
                $type = 'number';
            }

            $propertyName              = str_replace($fieldPrefix, '', $field);
            $propertyName              = str_replace(' ', '', ucwords(str_replace('_', ' ', $propertyName)));
            $properties[$propertyName] = $type;
            $columns[$field]           = $propertyName;
        }
        $entity->__setFieldPrefix($fieldPrefix);
        $entity->__setColumns($columns);
        $entity->__setProperties($properties);
        $moduleName = VSModule::parse($callerClass);
        $entity->__setModuleName($moduleName);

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
