<?php
/**
 * Class VSInstaller
 */

class VSInstallerData extends PDO
{
    private static $__instance  = null;
    private $__versions         = array();
    private $__tables           = array();
    private $__primaries        = array();
    private $__columns          = array();
    private $__columnProperties = array();

    public function onUpdate($value = "")
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['default'] = $value;
        return $this;
    }

    public function setMediumText()
    {
        $this->setType(null, 'MEDIUMTEXT');
        return $this;
    }

    public function setTinyText()
    {
        $this->setType(null, 'TINYTEXT');
        return $this;
    }

    public function setLongText()
    {
        $this->setType(null, 'LONGTEXT');
        return $this;
    }

    public function setText($limit = null)
    {
        $this->setType($limit, 'TEXT');
        return $this;
    }

    public function setVarchar($limit = null)
    {
        $this->setType($limit, 'VARCHAR');
        return $this;
    }

    public function setChar($limit = null)
    {
        $this->setType($limit, 'CHAR');
        return $this;
    }

    public function setTime($limit = null)
    {
        $this->setType($limit, 'TIME');
        return $this;
    }

    public function setTimeStamp($limit = null)
    {
        $this->setType($limit, 'TIMESTAMP');
        return $this;
    }

    public function setYear($limit = null)
    {
        $this->setType($limit, 'YEAR');
        return $this;
    }

    public function setDateTime($limit = null)
    {
        $this->setType($limit, 'DATETIME');
        return $this;
    }

    public function setDate()
    {
        $this->setType(null, 'DATE');
        return $this;
    }

    public function setDouble()
    {
        $this->setType(null, 'DOUBLE');
        return $this;
    }

    public function setFloat()
    {
        $this->setType(null, 'FLOAT');
        return $this;
    }

    public function setMediumInt($limit = 8)
    {
        $this->setType($limit, 'MEDIUMINT');
        return $this;
    }

    public function setSmallInt($limit = 6)
    {
        $this->setType($limit, 'SMALLINT');
        return $this;
    }

    public function setTinyInt($limit = 4)
    {
        $this->setType($limit, 'TINYINT');
        return $this;
    }

    public function setBigInt($limit = 20)
    {
        $this->setType($limit, 'BIGINT');
        return $this;
    }

    public function setInt($limit = 11)
    {
        $this->setType($limit);
        return $this;
    }

    public function defaultValue($value = "")
    {
        $columnKey = $this->__getColumnKey();

        $dataType = $this->__columnProperties[$columnKey]['type'];

        switch ($dataType) {
            case 'INT':
            case 'TINYINT':
            case 'SMALLINT':
            case 'MEDIUMIN':
            case 'BIGINT':$default = intval($value);
                break;
            case 'FLOAT':
            case 'DOUBLE':$default = floatval($value);
                break;
            default:$default = $value;
        }

        $this->__columnProperties[$columnKey]['default'] = $default;

        return $this;
    }

    public function setType($limit = 4, $type = "INT")
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['type'] = $type;
        if ($limit) {
            $this->__columnProperties[$columnKey]['limit'] = $limit;
        }

        return $this;
    }

    public function addComment($comment = "")
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['comment'] = $comment;

        return $this;
    }

    public function zerofill()
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['zerofill'] = true;

        return $this;
    }

    public function unsigned()
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['unsigned'] = true;

        return $this;
    }

    public function notNull()
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['notnull'] = true;

        return $this;
    }

    public function addColumn($field = "")
    {
        if (empty($field)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Column name cannot be null");
        }

        $tableKey = $this->__getTableKey();

        if (empty($tableKey)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Table must be declare before adding column");
        }

        //  if(!isset($this->__columnProperties[$columnKey]['type']) && !empty($columnKey))
        //     throw new Exception(__CLASS__."::".__FUNCTION__." - Column ".$columnKey." must have data type");
        //
        //  if(!empty($columnKey) && !empty($this->__columnProperties[$columnKey]['notnull'])
        //  && empty($this->__columnProperties[$columnKey]['default'])
        //  && empty($this->__columnProperties[$columnKey]['zerofill']))
        //     throw new Exception(__CLASS__."::".__FUNCTION__." - Column ".$columnKey." is not null but no zerofill or default value");

        $fieldName = str_replace(TABLE_PREFIX, "", $tableKey) . "_" . $field;

        $this->__columns[$tableKey][] = $fieldName;

        if (count($this->__columns[$tableKey]) > 1) {
            next($this->__columns[$tableKey]);
        }

        return $this;
    }

    public function setPrimaryKey($primaryField = "")
    {
        if (empty($primaryField)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Primary field name cannot be null");
        }

        $tableKey                       = $this->__getTableKey();
        $primaryFieldName               = str_replace(TABLE_PREFIX, "", $tableKey) . "_" . $primaryField;
        $this->__primaries[$tableKey][] = $primaryFieldName;

        $this->addColumn($primaryField);

        return $this;
    }

    private function __getColumnKey()
    {
        $tableKey = $this->__getTableKey();
        if (empty($tableKey) || empty($this->__columns[$tableKey])) {
            return;
        }

        return current($this->__columns[$tableKey]);
    }

    private function __getTableKey()
    {
        $versionKey = $this->__getVersionKey();
        if (empty($versionKey) || empty($this->__tables[$versionKey])) {
            return;
        }

        return current($this->__tables[$versionKey]);
    }

    private function __getVersionKey()
    {
        if (empty($this->__versions)) {
            return;
        }

        return current($this->__versions);
    }

    public function addTable($tableName)
    {
        if (empty($tableName)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Table name cannot be null");
        }

        $versionKey = $this->__getVersionKey();

        if (empty($versionKey)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Version must be declared before adding table");
        }

        //  if(count($this->__columns[$tableKey]) < 1 && !empty($tableKey))
        //     throw new Exception(__CLASS__."::".__FUNCTION__." - Table ".$tableKey." must have at least one column");
        //
        //  if(!isset($this->__primaries[$tableKey]) && !empty($tableKey))
        //     throw new Exception(__CLASS__."::".__FUNCTION__." - Table ".$tableKey." must have primary key");
        //
        //  if(!isset($this->__columnProperties[$columnKey]['type']) && !empty($columnKey))
        //     throw new Exception(__CLASS__."::".__FUNCTION__." - Column ".$columnKey." must have data type");
        //
        // if(!empty($columnKey) && !empty($this->__columnProperties[$columnKey]['notnull'])
        // && empty($this->__columnProperties[$columnKey]['default'])
        // && empty($this->__columnProperties[$columnKey]['zerofill']))
        //     throw new Exception(__CLASS__."::".__FUNCTION__." - Column ".$columnKey." is not null but no zerofill or default value");

        $this->__tables[$versionKey][] = $tableName;

        if (count($this->__tables[$versionKey]) > 1) {
            next($this->__tables[$versionKey]);
        }

        return $this;
    }

    public function setVersion($version)
    {
        $ver = intval(str_replace(".", "", $version));
        if ($ver < 10) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Version is in invalid format, the format must be used: x.x");
        }

        // $keys = $this->__getColumnKey();

        // if(count($this->__columns[$keys['t']]) < 1
        // && !empty($keys['t']) && !empty($keys['v']))
        //    throw new Exception(__CLASS__."::".__FUNCTION__." - Table ".$tableKey." must have at least one column");
        //
        // if(!isset($this->__primaries[$keys['t']])
        // && !empty($keys['t']) && !empty($versionKey))
        //    throw new Exception(__CLASS__."::".__FUNCTION__." - Table ".$tableKey." must have primary key");
        //
        // if(!isset($this->__columnProperties[$keys['c']]['type'])
        // && !empty($keys['c']) && !empty($keys['v']))
        //    throw new Exception(__CLASS__."::".__FUNCTION__." - Column ".$columnKey." must have data type");
        //
        // if(!empty($keys['c']) && !empty($keys['v'])
        // && $this->__columnProperties[$keys['c']]['notnull']
        // && empty($this->__columnProperties[$keys['c']]['default'])
        // && empty($this->__columnProperties[$keys['c']]['zerofill']))
        //    throw new Exception(__CLASS__."::".__FUNCTION__." - Column ".$columnKey." is not null but no zerofill or default value");

        $this->__versions[] = $ver;
        if (count($this->__versions) > 1) {
            next($this->__versions);
        }

        return $this;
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
