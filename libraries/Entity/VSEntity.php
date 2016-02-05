<?php
/**
 * Class VSEntity
 */

class VSEntity
{
    private static $__instance = null;
    private $__vars     = array();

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
                    $setVal = 0;
                    if (!empty($args[0])) {
                        $setVal = 1;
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

            if (!is_null($this->__vars[$v])) {
                $mappingData[$k] = $this->__vars[$v];
            }

        }
//ddd($this->__vars);
        return $mappingData;
    }

    /**
     * Loading entity.
     * @param $object - Object inherit VSModel.
     * @param $folderName - Folder name to identity entity path.
     * @param $functionName (string) - function want to call after loading Model.
     * @return object - entity object.
     */
    public function load($object, $folderName = '')
    {
        // Object must be passed to load entity
        if (!is_object($object)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Object must be specifed to load entity");
        }

        if (!$object instanceof VSModel) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Object must be instance of VSModel to load entity");
        }

        // Getting entity path
        $entityClass = "";
        $entityPath  = "";
        $callerClass = get_class($object);
        if (!empty($folderName)) {
            if($folderName == VS.ENTITY) {
                $entityClass = VS.ENTITY;
                $entityPath = VSString::getEntityPath($entityClass);
            }
            else {
                $entityClass = VSString::getEntityName($callerClass);
                $path = VSString::getModulePath($folderName).$entityClass.PHP_EXT;
                if(file_exists($path)) {
                    $entityPath = $path;
                }
                else {
                    $entityPath = VSString::getLibraryPath($folderName).$entityClass.PHP_EXT;
                }
            }
        } else {
            $entityClass = VSString::getEntityName($callerClass);
            $entityPath  = VSString::getEntityPath($callerClass);
        }

        if (!file_exists($entityPath)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not locate entity file: " . $entityPath);
        }

        $entity = VSLoad::getInstance()->load($entityClass, $entityPath);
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

        return $entity;
    }
}
