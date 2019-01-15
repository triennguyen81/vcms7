<?php
/**
 * Class VSConverterModel
 * @category Module
 * @package Importer
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSConverterModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName   = '';
    protected $_primaryKey  = '';
    protected $_fieldPrefix = '';

    public function convert($data = array()) {
        if(empty($data['srcTableName']) || empty($data['desTableName'])) {
            throw new VSException(__METHOD__." - Source or destination table name is empty");
        }

        if(empty($data['des_columns'])) {
            throw new VSException(__METHOD__." - There is no column selected");
        }
        // Get source columns
        $this->_tableName = $data['srcTableName'];
        $srcColumns = $this->getColumns();
        $srcColumnNames = VSArray::keys($srcColumns);
        // Build selected columns
        $elements = array();
        $elements['columns'] = array();
        foreach($data['des_columns'] as $index => $columnName) {
            if(empty($columnName)) continue;
            $elements['columns'][] = $srcColumnNames[$index];
            $selectedDesColumns[] = $columnName;
        }

        if(empty($data['size'])) {
            $elements['pagesize'] = intval(VSSetting::s('importer_convert_default_size',100));
        }
        else $elements['pagesize'] = intval($data['size']);

        if(!empty($data['sort'])) $elements['order'] = $data['sort'];

        $dataSet = $this->getPagingData($elements);
        $values = array();
        $bindingArray = array();
        foreach($dataSet as $row) {
            foreach($row as $value) {
                $values[] = $value;
            }
            $bindingArray[] = "(".trim(str_repeat("?,", count($row)), ",").")";
        }

        $insertSql = "INSERT INTO ".$data['desTableName']." (".VSDatabase::getColumnString('',$selectedDesColumns).") ".
            "VALUES ".VSString::implode(",",$bindingArray);
        ddd($insertSql);
    }

    public function setTableName($tableName = "") {
        if(empty($tableName)) {
            throw new VSException(__METHOD__." - Table name is empty");
        }

        $this->_tableName = $tableName;
    }

    /**
     * getInstance
     * @return $instance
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
        parent::__construct();
    }

}
