<?php
/**
 * Class VSEntity
 */

class VSEntity
{
    private static $__instance = null;
    private static $__vars     = array();

    private $__fieldPrefix = "";
    private $__columns     = array();
    private $__properties  = array();

    protected $_id = null;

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

            return $this->__vars[$property];
        }
        if (substr($method, 0, 3) == 'set') {
            if (isset($this->$propertyName)) {
                if ($this->__properties[$property] == 'number') {
                    $this->$propertyName = intval($args[0]);
                } elseif ($this->__properties[$property] == 'bool') {
                    $setVal = false;
                    if (!empty($args[0])) {
                        $setVal = true;
                    }

                    $this->$perpertyName = $setVal;
                } else {
                    $this->$propertyName = strval($args[0]);
                }

                return;
            }

            if ($this->__properties[$property] == 'number') {
                $this->__vars[$property] = intval($args[0]);
            } elseif ($this->__properties[$property] == 'bool') {
                $setVal = false;
                if (!empty($args[0])) {
                    $setVal = true;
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

            if (!empty($this->__vars[$v])) {
                $mappingData[$k] = $this->__vars[$v];
            }

        }
// ddd($this->__columns);
        return $mappingData;
    }

    public function load($object = null, $className = '', $functionName = 'index')
    {
        $calledClass = get_class($object);
        if (empty($calledClass) && empty($className)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not identify the entity to load: " . __LINE__);
        }

        if (empty($className)) {
            $className = VSString::getEntityName($calledClass);
        }

        $vsController = VS . CONTROLLER;
        $vsModel      = VS . MODEL;
        if (($object instanceof $vsController == false) && ($object instanceof $vsModel == false)) {
            $error = 'The Entity should access from the Controller or Model';
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - " . $error . ": " . __LINE__);
        }

        $entityPath = VSString::getEntityPath($className);
        if (file_exists($entityPath)) {
            $entity = VSLoad::getInstance()->load($className, $entityPath);
            if (method_exists($entity, $functionName)) {
                $entity->$functionName();
            }

            $fieldMeta   = $object->query("SELECT column_name,column_type FROM information_schema.columns WHERE table_name = '" . $object->getTableName() . "'");
            $fieldPrefix = str_replace(TABLE_PREFIX, "", $object->getTableName());
            $columns     = array();
            $properties  = array();
            foreach ($fieldMeta as $field) {
                $type = "string";
                if ($field['column_type'] == 'tinyint(1)') {
                    $type = "bool";
                } elseif (strpos($field['column_type'], 'int') !== false) {
                    $type = "number";
                }

                $propertyName                   = str_replace($fieldPrefix, "", $field['column_name']);
                $propertyName                   = str_replace(" ", "", ucwords(str_replace("_", " ", $propertyName)));
                $properties[$propertyName]      = $type;
                $columns[$field['column_name']] = $propertyName;
            }
            $entity->__setFieldPrefix($fieldPrefix);
            $entity->__setColumns($columns);
            $entity->__setProperties($properties);
            // ddd($entity->__columns);
            return $entity;
        }
        throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not load entity: " . $className);
    }
}
