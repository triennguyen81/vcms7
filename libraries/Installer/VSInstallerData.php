<?php
/**
 * Class VSInstaller
 */

class VSInstallerData
{
    private static $__instance  = NULL;
    private $__lang             = NULL;
    private $__pdo              = NULL;
    private $__versionMajors    = array();
    private $__versionMinors    = array();
    private $__tables           = array();
    private $__primaries        = array();
    private $__columns          = array();
    private $__columnProperties = array();
    private $__indexs           = array();
    private $__foreignKeys      = array();
    private $__dropColumns      = array();
    private $__renameColumns    = array();

    private $__queries   = array();
    private $__errorMsgs = array();

    private function __connectDB()
    {
        // Get database connection info
        $host     = VSConfig::getDatabase('host', 'backend');
        $database = VSConfig::getDatabase('database', 'backend');
        $username = VSConfig::getDatabase('username', 'backend');
        $password = VSConfig::getDatabase('password', 'backend');

        // try catch block start
        try {
            // use native pdo class and connect
            $this->__pdo = new PDO("mysql:host=$host; dbname=$database", $username, $password, array(
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
            ));
            // set pdo error mode silent
            $this->__pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
            /** If you want to Show Class exceptions on Screen, Uncomment below code **/
            $this->__pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            /** Use this setting to force PDO to either always emulate prepared statements (if TRUE),
            or to try to use native prepared statements (if FALSE). **/
            $this->__pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
            // set default pdo fetch mode as fetch assoc
            $this->__pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // get pdo error and pass on error method
            die("ERROR in establish connection: " . $e->getMessage());
        }
    }

    private function __disconnectDB()
    {
        $this->__pdo = NULL;
    }

    /**
     * Start database transaction.
     */
    public function start() {
        $this->__connectDB();
        $this->__pdo->beginTransaction();
    }

    /**
     * Rollback database transaction
     */
    public function back() {
        $this->__pdo->rollBack();
        $this->__disconnectDB();
    }

    /**
     * Commit transaction
     */
    public function end() {
        $this->__pdo->commit();
        $this->__disconnectDB();
    }

    public function installModule()
    {
        foreach ($this->__queries as $v) {
            foreach ($v as $query) {
                try {
                    $this->__pdo->query($query);
                } catch (PDOException $e) {
                    $this->__pdo->rollBack();
                    $this->__errorMsgs[] = $e->getMessage();
                    return FALSE;
                }
            }
        }

        return TRUE;
    }

    public function getErrors()
    {
        return $this->__errorMsgs;
    }

    private function __getDropColumns($tables=array()) {
        $dropColumns = array();
        $result = TRUE;
        foreach ($this->__dropColumns as $version) {
            foreach ($version as $table => $columns) {
                // Check if the table exists
                if(!in_array($table,$tables)) {
                    $this->__errorMsgs[] = sprintf($this->__lang->t('install_drop_column_no_table',"Bảng (Table) %s không tồn tại để drop cột (Column) %s"),$table,implode(", ",$columns));
                    $result = FALSE;
                    continue;
                }

                // Check if table there is any columns of table
                if(!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = sprintf($this->__lang->t('install_rename_no_column_defined', "Cột (Column) %s không được define trong bảng (Table) %s để thực hiện thay đổi tên"),implode(", ",$columns),$table);
                    $result = FALSE;
                    continue;
                }

                // Check if columns want to drop exists
                $intersectCols = array_intersect($columns,$this->__columns[$table]);
                if(count($columns) != count($intersectCols)) {
                    $notExistColumns = array_diff($columns,$intersectCols);
                    $this->__errorMsgs[] = sprintf($this->__lang->t('install_drop_column_not_exists',"Cột (Column) %s không tồn tại để drop"),implode(", ",$notExistColumns));
                    $result = FALSE;
                    continue;
                }

                $dropColumns = array_merge($dropColumns, $columns);
            }
        }

        return array(
            'type'  => $result,
            'data'  => $dropColumns
        );
    }

    private function __getRenameColumns($tables) {
        $renameColumns = array();
        $result = TRUE;
        foreach ($this->__renameColumns as $version) {
            foreach ($version as $table => $columns) {
                // Check if the table exists
                if(!in_array($table,$tables)) {
                    $this->__errorMsgs[] = sprintf($this->__lang->t('install_rename_column_no_table',"Bảng (Table) %s không tồn tại để thay đổi tên cột (Column) %s"),$table,current($columns)[0]);
                    $result = FALSE;
                    continue;
                }

                // Check if table there is any columns of table
                if(!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = sprintf($this->__lang->t('install_rename_no_column_defined', "Cột (Column) %s không được define trong bảng (Table) %s để thực hiện thay đổi tên"));
                    $result = FALSE;
                    continue;
                }

                foreach ($columns as $column) {
                    // Check if columns want to drop exists
                    if(!in_array($column[0],$this->__columns[$table])) {
                        $this->__errorMsgs[] = sprintf($this->__lang->t('install_rename_column_not_exists',"Cột (Column) %s không tồn tại để thay đổi tên"),$column[0]);
                        $result = FALSE;
                        continue;
                    }

                    $renameColumns['old'][]      = $column[0];
                    $renameColumns['new'][$column[0]] = $column[1];
                }
            }
        }

        return array(
            'type' => $result,
            'data' => $renameColumns
        );
    }

    /**
     * Validate table schema for upgrading and building query.
     */
    public function validateUpgrade($fromVersion) {
        $result = TRUE;

        $arrayFromVersion = VSArray::getVersion($fromVersion);

    }

    /**
     * Validate table schema for installation and building query.
     */
    public function validateInstall()
    {
        $result = TRUE;

        // No schema for any version? No need to do anything
        if(count($this->__versionMajors) < 1) return TRUE;

        // Getting tables
        $tables = array();
        foreach($this->__tables as $version) {
            $tables = array_merge($version,$tables);
        }

        // There is no tables? No need to do anything
        if(count($tables) < 1) return TRUE;

        // Getting columns will be drop in all versions
        $dropColumns = array();
        $dropColumnsResult = $this->__getDropColumns($tables);
        if($dropColumnsResult['type'] === FALSE) $result = FALSE;
        $dropColumns = $dropColumnsResult['data'];

        // Getting column will be rename in all versions
        $renameColumns = array();
        $renameColumnsResult = $this->__getRenameColumns($tables);
        if($renameColumnsResult['type'] === FALSE) $result = FALSE;
        $renameColumns = $renameColumnsResult['data'];

        foreach ($this->__versionMajors as $versionMajor) {
            foreach ($this->__versionMinors[$versionMajor] as $versionMinor) {
                $version = $versionMajor . $versionMinor;

                // This version having schema?
                if (!isset($this->__tables[$version])) {
                    continue;
                }

                foreach ($this->__tables[$version] as $table) {
                    // Table must have primary
                    if (!isset($this->__primaries[$table])) {
                        $this->__errorMsgs[] = sprintf($this->__lang->t('install_table_no_primary', "Bảng (Table) %s không có khoá chính (Primary Key)"), $table);
                        $result              = FALSE;
                        continue;
                    }

                    $columnStrings = array();
                    foreach ($this->__columns[$table] as $column) {
                        if (empty($this->__columnProperties[$column]['type'])) {
                            $this->__errorMsgs[] = sprintf($this->__lang->t('install_column_no_type', "Cột (Column) thuộc bảng (Table) %s chưa xác định kiểu dữ liệu"), $column, $table);
                            $result              = FALSE;
                            continue;
                        }

                        // Ignore if this column will be drop on later version
                        if (in_array($column, $dropColumns)) {
                            continue;
                        }

                        // Build add column query
                        $sqlCol = $this->__buildAddColumn($column, $table);

                        // If this column will be change name later, replace it
                        if (in_array($column, $renameColumns['old'])) {
                            $sqlCol = str_replace($column, $renameColumns['new'][$column], $sqlCol);
                        }

                        if (!empty($sqlCol)) {
                            $columnStrings[] = $sqlCol;
                        }

                    }

                    // Adding primary key
                    $columnStrings[] = "PRIMARY KEY (`" . $this->__primaries[$table] . "`)";
                    // Adding index
                    if(isset($this->__indexs[$table])) {
                        foreach ($this->__indexs[$table]['index'] as $indexKey => $iColumns) {
                            if (count(array_intersect($dropColumns, $iColumns)) > 0) {
                                continue;
                            }

                            $sqlIndex = $this->__buildAddIndex($table, $indexKey, $iColumns);
                            if ($sqlIndex === FALSE) {
                                $result = FALSE;
                                continue;
                            }

                            // If this column will be change name later, replace it
                            $intersectColumnsIndex = array_intersect($iColumns, $renameColumns['old']);
                            if (count($intersectColumnsIndex) > 1) {
                                foreach($intersectColumnsIndex as $interColumn) {
                                    $sqlCol = str_replace($interColumn, $renameColumns['new'][$interColumn], $sqlCol);
                                }
                            }

                            $columnStrings[] = $sqlIndex;
                        }
                    }

                    // Adding foreign keys
                    if (isset($this->__foreignKeys[$table])) {
                        $fkResult = $this->__buildForeignKey($table,$dropColumns,$renameColumns);
                        if($fkResult !== FALSE)
                            $columnStrings = array_merge($columnStrings,$fkResult);
                        else $result = $fkResult;
                    }

                    $sqlTable                       = $this->__getQuery('create_table');
                    $this->__queries[$version][] = sprintf($sqlTable, $table, implode(", ", $columnStrings));
                }
            }
        }

        return $result;
    }

    private function __buildForeignKey($table,$dropColumns,$renameColumns) {
        $refTables = array();
        $fkStrings = array();
        $result = TRUE;

        foreach($this->__foreignKeys[$table]['key'] as $kFK => $foreignKey) {
            if(in_array($foreignKey,$dropColumns)) continue;

            $refTable = $this->__foreignKeys[$table]['table'][$kFK];
            if(in_array($refTable,$refTables)) {
                $this->__errorMsgs[] = sprintf($this->__lang->t('install_ref_table_duplicate',"Không thể có hơn 1 khoá ngoại (Foreign Key) tham chiếu đến cùng 1 bảng (Table) %s"),$refTable);
                $result = FALSE;
                continue;
            }

            $refTables[] = $refTable;

            // Check if column exist
            if(!in_array($foreignKey,$this->__columns[$table])) {
                $this->__errorMsgs[] = sprintf($this->__lang->t('install_foreign_keys_not_exist',"Cột (Column) %s không tồn tại để thiết lập Khoá ngoại (Foreign Key)"),$foreignKey);
                $result = FALSE;
                continue;
            }

            // Check if reference table exist
            if(!isset($this->__columns[$refTable])) {
                $this->__errorMsgs[] = sprintf($this->__lang->t('install_ref_table_not_exist',"Bảng tham chiếu (Reference Table) %s không tồn tại"),$refTable);
                $result = FALSE;
                continue;
            }

            // Check if reference column exist
            $refCol = $this->__foreignKeys[$table]['column'][$kFK];
            if (!in_array($refCol, $this->__columns[$refTable])) {
                $this->__erorrMsgs[] = sprintf($this->__lang->t('install_reference_keys_not_exist', "Khoá ngoại (Foreign Key) %s không tồn tại"), $refCol);
                $result              = FALSE;
                continue;
            }

            $sqlForeignKey = $this->__getForeignKeySQLString($table, $kFK);
            // Replace if there are columns renamed in later version
            if(in_array($foreignKey,$renameColumns['old']))
                $sqlForeignKey = str_replace($foreignKey,$renameColumns['new'][$foreignKey],$sqlForeignKey);

            if(in_array($refCol,$renameColumns['old']))
                $sqlForeignKey = str_replace($refCol,$renameColumns['new'][$refCol],$sqlForeignKey);

            $fkStrings[] = $sqlForeignKey;
        }

        if($result === FALSE) return $result;

        return $fkStrings;
    }

    private function __getForeignKeySQLString($table, $key)
    {
        // Foreign Key name
        $fkName = $table . "_ibfk" . $key;
        // Column as foreign keys
        $fk = "`" .$this->__foreignKeys[$table]['key'][$key]. "`";
        // Reference table
        $ref = $this->__foreignKeys[$table]['table'][$key];
        // Reference columns
        $refCol = "`" .$this->__foreignKeys[$table]['column'][$key] . "`";
        // On delete
        $onDelete = $this->__foreignKeys[$table]['delete'][$key];
        // On update
        $onUpdate = $this->__foreignKeys[$table]['update'][$key];

        $sqlFK = sprintf($this->__getQuery('add_foreign_key'), $fkName, $fk, $ref, $refCol, $onDelete, $onUpdate);

        return $sqlFK;
    }

    /**
     * Build the index.
     * @param $table - Table to build index.
     * @param $indexKey - Key in $this->__index[tblName]['index'] array for mapping with its name and type.
     * @param $indexColumns - Columns in this index.
     * @return string - SQL of index or FALSE if there is errors.
     */
    private function __buildAddIndex($table, $indexKey, $indexColumns)
    {
        $sqlIndex = "";

        // Check if column exist
        $intersectColumns = array_intersect($indexColumns, $this->__columns[$table]);
        if(count($intersectColumns) != count($indexColumns)) {
            $indexColumn = current(array_diff($indexColumns,$intersectColumns));
            $this->__errorMsgs[] = sprintf($this->__lang->t('install_column_index_not_exist',"Cột (column) %s không tồn tại để thiết lập chỉ mục (index)"),$indexColumn);
            return FALSE;
        }

        if (isset($this->__indexs[$table]['type'][$indexKey])) {
            if ($this->__indexs[$table]['type'][$indexKey] == 'FULLTEXT') {
                // Checking if column is valid for fulltext index
                $validFullText = FALSE;
                $indexColumn   = "";
                foreach ($indexColumns as $iv) {
                    if (strpos($this->__columnProperties[$iv]['type'], 'CHAR') !== FALSE
                        || strpos($this->__columnProperties[$iv]['type'], 'TEXT') !== FALSE) {
                        $validFullText = TRUE;
                        continue;
                    } else {
                        $validFullText = FALSE;
                        $indexColumn   = $iv;
                        break;
                    }
                }
                if ($validFullText == FALSE) {
                    $this->__errorMsgs[] = sprintf($this->__lang->t('install_column_index_invalid_fulltext', "Cột (column) %s không thể được lập chỉ mục (index) với định dạng FULLTEXT"), $indexColumn);
                    return FALSE;
                }
                $sqlIndex .= "FULLTEXT";
            } else {
                $sqlIndex .= "UNIQUE";
            }

        }

        $indexCol = "`" . implode("` ASC, `", $indexColumns) . "` ASC";
        $sqlIndex .= " INDEX `" . $this->__indexs[$table]['name'][$indexKey] . "` (" . $indexCol . ")";

        return $sqlIndex;
    }

    /**
     * Build the column query part for creating table
     * @param $column - Column want to build.
     * @param $table - Table hold column.
     * @return string - SQL string part for column
     */
    private function __buildAddColumn($column, $table)
    {
        if (empty($column) || empty($table)) {
            return;
        }

        $sqlCol = "`" . $column . "`";

        $sqlCol .= " " . $this->__columnProperties[$column]['type'];

        // Check if this column is string type
        $stringType = FALSE;
        if (strpos($this->__columnProperties[$column]['type'], 'CHAR') !== FALSE
            || strpos($this->__columnProperties[$column]['type'], 'TEXT') !== FALSE) {
            $stringType = TRUE;
        }

        if (!empty($this->__columnProperties[$column]['limit'])) {
            $sqlCol .= "(" . $this->__columnProperties[$column]['limit'] . ")";
        }

        if (!empty($this->__columnProperties[$column]['unsigned'])) {
            if ($stringType) {
                $this->__errorMsgs[] = sprintf($this->__lang->t('install_column_type_unsigned_invalid', "Cột (Column) %s không phù hợp với thuộc tính UNSIGNED"), $column);
                return FALSE;
            } else {
                $sqlCol .= " UNSIGNED";
            }
        }

        if (!empty($this->__columnProperties[$column]['notnull']) || $this->__primaries[$table] == $column) {
            $sqlCol .= " NOT NULL";
        }

        if ($this->__primaries[$table] == $column) {
            $sqlCol .= " AUTO_INCREMENT";
        }

        if (!empty($this->__columnProperties[$column]['default'])) {
            if(strpos($this->__columnProperties[$column]['type'],'TEXT') !== FALSE) {
                $this->__errorMsgs[] = sprintf($this->__lang->t('install_column_default_invalid', "Cột (Column) %s với kiểu BLOB/TEXT không phù hợp với thuộc tính DEFAULT"), $column);
                return FALSE;
            }

            $sqlCol .= " DEFAULT ";
            if ($stringType) {
                $sqlCol .= "'" . $this->__columnProperties[$column]['default'] . "'";
            } else {
                $sqlCol .= $this->__columnProperties[$column]['default'];
            }

        }

        if (!empty($this->__columnProperties[$column]['onupdate'])) {
            $sqlCol .= ' ON UPDATE ' . $this->__columnProperties[$column]['onupdate'];
        }

        if (!empty($this->__columnProperties[$column]['comment'])) {
            $sqlCol .= " COMMENT '" . $this->__columnProperties[$column]['comment'] . "'";
        }

        return $sqlCol;
    }

    private function __getQuery($queryType = "")
    {
        if (empty($queryType)) {
            return;
        }

        $sqlArray = array(
            'create_table'    => "CREATE TABLE IF NOT EXISTS `" . TABLE_PREFIX . "%s` (%s) COLLATE='utf8_general_ci' ENGINE=InnoDB AUTO_INCREMENT=1",
            'add_foreign_key' => "CONSTRAINT `" . TABLE_PREFIX . "%s` FOREIGN KEY (%s) REFERENCES `" . TABLE_PREFIX . "%s` (%s) ON DELETE %s ON UPDATE %s",
        );

        return $sqlArray[$queryType];
    }

    public function renameColumn($old = "", $new = "", $table = "")
    {
        if (empty($old) || empty($new) || empty($table)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Column name cannot be null");
        }

        $versionKey = $this->__getVersionKey();
        $oldName    = $table . "_" . $old;
        $newName    = $table . "_" . $new;

        if ($this->__primaries[$table] == $oldName) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not rename primary key");
        }

        $this->__renameColumns[$versionKey][$table][] = array($oldName, $newName);

        return $this;
    }

    public function dropColumn($field = "", $table = "")
    {
        if (empty($field) || empty($table)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Column name cannot be null");
        }

        $versionKey = $this->__getVersionKey();
        $fieldName  = $table . "_" . $field;

        $this->__dropColumns[$versionKey][$table][] = $fieldName;

        return $this;
    }

    public function fulltext()
    {
        $indexKey = $this->__getIndexKey();
        $tableKey = $this->__getTableKey();

        $this->__indexs[$tableKey]['type'][$indexKey] = 'FULLTEXT';

        return $this;
    }

    public function unique()
    {
        $indexKey = $this->__getIndexKey();
        $tableKey = $this->__getTableKey();

        $this->__indexs[$tableKey]['type'][$indexKey] = 'UNIQUE';

        return $this;
    }

    private function __fkAction($type, $action = 'delete')
    {
        $foreignKey = $this->__getKeyOfForeignKey();
        $tableKey   = $this->__getTableKey();

        $this->__foreignKeys[$tableKey][$action][$foreignKey] = $type;
        return $this;
    }

    public function fkUpdate($type = "CASCADE")
    {
        $this->__fkAction($type, 'update');
        return $this;
    }

    public function fkDelete($type = "CASCADE")
    {
        $this->__fkAction($type, 'delete');
        return $this;
    }

    private function __getKeyOfForeignKey()
    {
        $tableKey = $this->__getTableKey();
        return key($this->__foreignKeys[$tableKey]['key']);
    }

    public function addForeignKey($column = "", $refColumn = "", $refTable = "")
    {
        $tableKey = $this->__getTableKey();

        $setForeignKey = $tableKey . "_" . $column;

        $this->__foreignKeys[$tableKey]['key'][] = $setForeignKey;
        if (count($this->__foreignKeys[$tableKey]['key']) > 1) {
            next($this->__foreignKeys[$tableKey]['key']);
        }

        $this->__foreignKeys[$tableKey]['table'][]  = $refTable;
        $this->__foreignKeys[$tableKey]['column'][] = $refTable."_".$refColumn;

        return $this;
    }

    public function addIndex($index = "", $name = "")
    {
        $tableKey = $this->__getTableKey();

        $setIndex = NULL;
        if (is_array($index)) {
            $indexString = $tableKey . "_" . implode(',' . $tableKey . "_", $index);
            $setIndex    = explode(",", $indexString);
        } else {
            $setIndex = array($tableKey . "_" . $index);
        }

        $this->__indexs[$tableKey]['index'][] = $setIndex;
        if (count($this->__indexs[$tableKey]['index']) > 1) {
            next($this->__indexs[$tableKey]['index']);
        }

        if (empty($name)) {
            if (is_array($index)) {
                $indexName = implode("_", $index);
            } else {
                $indexName = $index;
            }

        } else {
            $indexName = $name;
        }

        $indexName                           = $indexName;
        $this->__indexs[$tableKey]['name'][] = $indexName;

        return $this;
    }

    public function __getIndexKey()
    {
        $tableKey = $this->__getTableKey();
        return key($this->__indexs[$tableKey]['index']);
    }

    public function onUpdate($value = "")
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['onupdate'] = $value;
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

        $fieldName = $tableKey . "_" . $field;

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

        $tableKey                     = $this->__getTableKey();
        $primaryFieldName             = $tableKey . "_" . $primaryField;
        $this->__primaries[$tableKey] = $primaryFieldName;

        $this->addColumn($primaryField);
        $this->addIndex($primaryField, $primaryField . "_UNIQUE")->unique();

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
        if (empty($this->__versionMajors) || empty($this->__versionMinors)) {
            return;
        }
        return (string) $this->__getMajorKey() . $this->__getMinorKey();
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

        $this->__tables[$versionKey][] = $tableName;

        if (count($this->__tables[$versionKey]) > 1) {
            next($this->__tables[$versionKey]);
        }

        return $this;
    }

    private function __getMajorKey()
    {
        if (empty($this->__versionMajors)) {
            return;
        }

        return current($this->__versionMajors);
    }

    private function __getMinorKey()
    {
        if (count($this->__versionMinors) < 1) {
            return;
        }

        $majorKey = $this->__getMajorKey();
        return current($this->__versionMinors[$majorKey]);
    }

    public function setVersion($version)
    {
        $verArray = explode(".", $version);
        $major    = intval($verArray[0]);
        $minor    = intval($verArray[1]);
        if (count($verArray) != 2) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Version is in invalid format, the format must be used: x.x");
        }

        $majorKey = intval($this->__getMajorKey());
        if ($major > $majorKey) {
            $this->__versionMajors[] = $major;
            if (count($this->__versionMajors) > 1) {
                next($this->__versionMajors);
            }

        }

        $this->__versionMinors[$major][] = $minor;
        if (count($this->__versionMinors[$major]) > 1) {
            next($this->__versionMinors[$major]);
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
        $this->__lang = VSLanguageBackend::getInstance();
    }
}
