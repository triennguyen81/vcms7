<?php
/**
 * Class VSEntity
 */

class VSEntity
{
    private static $__instance = null;
    private $__vars            = array();

    private $__fieldPrefix = "";
    private $__columns     = array();
    private $__properties  = array();
    private $__moduleName  = "";

    protected $_id = null;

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

    public function getItemSlug()
    {
        // If this item have no slug, return detail slug
        if (empty($this->getSlug())) {
            $slug = strtolower($this->__moduleName) . '/detail/' . $this->getId();
            return $slug;
        }

        $slugFormat = VSSettingBackend::s('seo_slug_format', "%detail%/%itemname%");

        return $this->__buildSlug($slugFormat);
    }

    public function getCategorySlug()
    {
        if (!$this->hasField('categories_id')) {
            return;
        }

        $categoryId = $this->getCategoriesId();

        if (empty($categoryId)) {
            return;
        }

        try {
            $category = VSModel::getInstance()->load("VSCategoryModel")->getItem($categoryId);
        } catch (VSException $e) {
            return;
        }

        return VSString::slugify($category->getTitle());
    }

    private function __buildSlug($slugFormat = "")
    {
        // Module name
        $moduleName = strtolower($this->__moduleName);
        // Item name
        $itemSlug = $this->getSlug();
        // Category name
        $categorySlug = $this->getCategorySlug();
        // Setting date, month, day, year
        $currentTime = strtotime($this->getCreatedAt());
        $date        = date("Y/m/d", $currentTime);
        $year        = date("Y", $currentTime);
        $month       = date("m", $currentTime);
        $day         = date("d", $currentTime);

        $replaceFormat = array(
            '%detail%'   => $moduleName . "/detail",
            '%date%'     => $date,
            '%year%'     => $year,
            '%month%'    => $month,
            '%day%'      => $day,
            '%itemname%' => $itemSlug,
            '%category%' => $categorySlug,
        );

        $slug = strtr($slugFormat, $replaceFormat);

        return $slug;
    }

    private function __setModuleName($className = "")
    {
        $this->__moduleName = VSString::getModuleName($className);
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

        if (array_key_exists('Lang', $this->__properties)) {
            $this->__vars['Lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        }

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

    public function getEntityName($entityPath = "")
    {
        $parts      = explode(DS, $entityPath);
        $fileName   = end($parts);
        $entityName = strstr($fileName, ".", true);

        return $entityName;
    }

    /**
     * Loading entity.
     * @param $object - Object inherit VSModel.
     * @return object - entity object.
     */
    public function load($object, $customEntity = "")
    {
        // Object must be passed to load entity
        if (!is_object($object)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Object must be specifed to load entity");
        }

        if (!$object instanceof VSModel) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Object must be instance of VSModel to load entity");
        }

        // Getting entity path
        $callerClass = get_class($object);
        $entityPath  = VSFile::getEntityPath($callerClass);
        if (!empty($customEntity)) {
            $entityClass = $customEntity;
        } else {
            $entityClass = $this->getEntityName($entityPath);
        }

        $entity = clone VSLoad::getInstance()->load($entityClass, $entityPath);

        $fieldMeta   = $object->getColumns();
        $fieldPrefix = str_replace(TABLE_PREFIX, "", $object->getTableName());
        $columns     = array();
        $properties  = array();
        foreach ($fieldMeta as $field) {
            $type = "string";
            if ($field['type'] == 'tinyint(1)') {
                $type = "bool";
            } elseif (strpos($field['type'], 'int') !== false) {
                $type = "number";
            }

            $propertyName              = str_replace($fieldPrefix, "", $field['name']);
            $propertyName              = str_replace(" ", "", ucwords(str_replace("_", " ", $propertyName)));
            $properties[$propertyName] = $type;
            $columns[$field['name']]   = $propertyName;
        }
        $entity->__setFieldPrefix($fieldPrefix);
        $entity->__setColumns($columns);
        $entity->__setProperties($properties);
        $entity->__setModuleName($callerClass);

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
