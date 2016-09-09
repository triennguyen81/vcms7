<?php
/**
 * Class VSInstallerData
 * This class contains all functions to build schema for VSInstaller.
 * @category Library
 * @package Installer
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 */

class VSInstallerData
{
    private static $__instance  = null;

    /**
     * PHP PDO object.
     * @var PDO
     */
    private $__pdo              = null;

    /**
     * Store all major version of module
     * @var array (index => version number)
     */
    private $__versionMajors    = array();

    /**
     * Store all minor version of module
     * @var array (
     *      major => array(index => version number)
     * )
     */
    private $__versionMinors    = array();

    /**
     * Store list of tables
     * @var array (
     *       version => array(table_name[, table_name])
     * )
     */
    private $__tables           = array();

    /**
     * Store list of primary key of tables
     * @var array (
     *      table_name => primary_key
     * )
     */
    private $__primaries        = array();

    /**
     * Store list of columns in tables
     * @var array (
     *      table_name => array(index => column_name)
     * )
     */
    private $__columns          = array();

    /**
     * Store list of column properties (definitions)
     * @var array (
     *      column_name => array(
     *      	'type' => data type (INT, VARCHAR,...),
     *      	'limit' => data lenght,
     *      	'default' => default value,
     *      	'notnull' => boolean,
     *      	'unsigned' => boolean,
     *      	'comment' => stringstring
     *      )
     * )
     */
    private $__columnProperties = array();

    /**
     * Store list indexs of tables
     * @var array (
     *      table_name => array(
     *      	'index' => array (index => array(column_name[, column_name])),
     *      	'name' => array (index_name[, index_name])
     *      	'type' => array (MySQL index type[, MySQL index type])
     *      )
     * )
     */
    private $__indexs           = array();

    /**
     * Store list foreign keys of tables
     * @var array (
     *      table_name => array (
     *      	'key' => array (key_name[, key_name]),
     *      	'table' => array (table_name[, table_name])
     *      	'column' => array (column_name[, column_name])
     *      	'delete' => array (MySQL ON DELETE type[, MySQL ON DELETE type)
     *      	'update' => array (MySQL ON UPDATE type[, MySQL ON UPDATE type),
     *
     *      )
     * )
     */
    private $__foreignKeys      = array();

    /**
     * Store list of columns to drop in tables
     * @var array (
     *      version => array (
     *      	table_name => array (column_name[, column_name])
     *      )
     * )
     */
    private $__dropColumns      = array();

    /**
     * Store list of rename columns in tables
     * @var array (
     *      version => array (
     *      	table_name => array (old_name, new_name)
     *      )
     * )
     */
    private $__renameColumns    = array();

    /**
     * Flag to idetify that renameing command is on.
     * @var boolean
     */
    private $__isRenaming = false;

    /**
     * Store list of modify columns in tables
     * @var array (
     *      version => array (
     *      	table_name => array (column_name => definition)
     *      )
     * )
     */
    private $__modifyColumns    = array();

    /**
     * Flag to identify that modifying command is on.
     * @var boolean
     */
    private $__isModifying = false;

    /**
     * Store list of dependent tables from dependent modules
     * @var array (table_name[, table_name])
     */
    private $__dependentTables  = array();

    /**
     * Store list of dependent columns in tables from dependent modules
     * @var array (
     *      table_name => array (column_name[, column_name])
     * )
     */
    private $__dependentColumns = array();

    /**
     * Store queries after validation.
     * @see VSInstallerData::validateInstall(), VSInstallerData::validateUpgrade()
     * @var array
     */
    private $__queries   = array();

    /**
     * List of error messages if there is errors after validation
     * @var array
     */
    private $__errorMsgs = array();

    public function addDependentData($tables = array(), $columns = array())
    {
        if (count($tables) < 1) {
            return;
        }

        $this->__dependentTables  = array_merge($tables, $this->__dependentTables);
        $this->__dependentColumns = array_merge($columns, $this->__dependentColumns);
    }

    public function getColumns()
    {
        return $this->__columns;
    }

    public function getTables()
    {
        $tables = array();
        foreach ($this->__tables as $version) {
            $tables = array_merge($version, $tables);
        }
        // Remove duplicate tables
        $tables = array_unique($tables);

        return $tables;
    }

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
        $this->__pdo = null;
    }

    /**
     * Start database transaction.
     */
    public function start()
    {
        $this->__connectDB();
        try {
            $this->__pdo->beginTransaction();
        } catch (PDOException $e) {
            $this->__errorMsgs[] = $e->getMessage();
        }
    }

    /**
     * Rollback database transaction
     */
    public function back()
    {
        if ($this->__pdo->inTransaction()) {
            $this->__pdo->rollBack();
        }
        $this->__disconnectDB();
    }

    /**
     * Commit transaction
     */
    public function end()
    {
        if ($this->__pdo->inTransaction()) {
            $this->__pdo->commit();
        }
        $this->__disconnectDB();
    }

    public function uninstall()
    {
        // Getting tables
        $tables = $this->getTables();

        // No table? Nothing to do
        if (count($tables) < 1) {
            return true;
        }

        // First getting reference tables in foreign key
        $refTables = array();
        $keyTables = array();
        foreach ($this->__foreignKeys as $table => $foreignKey) {
            $keyTables[] = $table;
            foreach ($foreignKey['table'] as $refTable) {
                $refTables[] = $refTable;
            }
        }
        $refTables = array_unique($refTables);

        // Start drop tables that have no table reference to them first
        $noRefTables   = array_diff($tables, $refTables);
        $strDropTables = "`" . TABLE_PREFIX . implode("`,`" . TABLE_PREFIX, $noRefTables) . "`";

        try {
            $this->__pdo->query(sprintf($this->__getQuery('drop_table'), $strDropTables));
        } catch (PDOException $e) {
            $this->__errorMsgs[] = $e->getMessage();
            return false;
        }
        // Start drop tables that have tables reference to
        $refKeyTables = array_intersect($keyTables, $refTables);
        $dropResult   = $this->__dropRefTables($refKeyTables);
        if ($dropResult === false) {
            return false;
        }

        $refNoKeyTables = array_diff($refTables, $keyTables);
        $refNoKeyTables = array_intersect($refNoKeyTables, $tables);

        $strDropTables = "`" . TABLE_PREFIX . implode("`,`" . TABLE_PREFIX, $refNoKeyTables) . "`";
        try {
            $this->__pdo->query(sprintf($this->__getQuery('drop_table'), $strDropTables));
        } catch (PDOException $e) {
            $this->__errorMsgs[] = $e->getMessage();
            return false;
        }

        return true;
    }

    private function __dropRefTables($refKeyTables = array())
    {
        if (count($this->__foreignKeys) < 1) {
            return true;
        }
        $tables = array();
        foreach ($this->__foreignKeys as $keyTable => $refs) {
            // Unset table that have been dropped
            if (!in_array($keyTable, $refKeyTables)) {
                unset($this->__foreignKeys[$keyTable]);
                continue;
            }

            $hasRef = fasle;
            foreach ($this->__foreignKeys as $kTable => $refs1) {
                if ($kTable == $keyTable) {
                    continue;
                }

                if (in_array($keyTable, $refs1['table'])) {
                    $tables[] = $keyTable;
                    $hasRef   = true;
                }

            }
            if ($hasRef === false) {
                try {
                    $this->__pdo->query(sprintf($this->__getQuery('drop_table'), $keyTable));
                    unset($this->__foreignKeys[$keyTable]);
                } catch (PDOException $e) {
                    $this->__errorMsgs[] = $e->getMessage();
                    return false;
                }
            }
        }

        $this->__dropRefTables($tables);
        return true;
    }

    public function runQueries()
    {
        // Begin transaction
        if(!$this->__pdo->inTransaction()) $this->__pdo->beginTransaction();

        foreach ($this->__queries as $query) {
            try {
                $this->__pdo->query($query);
            } catch (PDOException $e) {
                $this->__errorMsgs[] = $e->getMessage();
                // Rollback transaction
                $this->__pdo->rollback();
                return false;
            }
        }
        // Commit transaction
        $this->__pdo->commit();
        return true;
    }

    private function __buildMessage($key = "", $text = "")
    {
        if (empty($text) || empty($key)) {
            throw new VSException("Key and text cannot be empty");
        }

        $arguments = array_slice(func_get_args(), 2);

        $msg = "";

        $strEval = 'sprintf(';
        if (defined('VS_INSTALL')) {
            $strEval .= '$text';
        } else {
            $strEval .= 'VSLanguageBackend::getInstance()->t($key,$text)';
        }

        $strEval .= ',$arguments[' . implode('],$arguments[', array_keys($arguments)) . ']);';

        $strEval = '$msg = ' . $strEval;
        eval($strEval);

        return $msg;
    }

    public function getErrors()
    {
        return $this->__errorMsgs;
    }

    /**
     * Get columns need to be dropped
     * @param  array $tables      - List of full tables.
     * @param  array $versionKeys - List of versions.
     * @return mixed              - List of dropped columns or false.
     */
    private function __getDropColumnsFromVersions($tables, $versionKeys)
    {
        $result      = true;
        $dropColumns          = array();

        // No need to do anything if dropColumns is empty
        if(empty($this->__dropColumns)) return array(
            'type' => $result,
            'data' => $dropColumns
        );

        // Getting drop columns just with version need to upgrade

        $intersectDropColumns = array_intersect_key($this->__dropColumns, $versionKeys);
        // $dropColumnsResult    = $this->__getDropColumns($fullTables, $intersectDropColumns);
        // if ($dropColumnsResult['type'] === false) {
        //     $result = false;
        // }
        // $dropColumns = $dropColumnsResult['data'];
        // ddd($intersectDropColumns,$this->__dropColumns,$versionKeys);
        foreach ($intersectDropColumns as $version => $tbls) {
            // Ignore previous versions
            // if(!in_array($version, $versionKeys)) continue;

            foreach ($tbls as $table => $columns) {
                // Check if the table exists
                if (!in_array($table, $tables)) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_drop_column_no_table', "Bảng (Table) %s không tồn tại để drop cột (Column) %s", $table, implode(", ", $columns));
                    $result['type']              = false;
                    continue;
                }

                // Check if table there is any columns of table
                if (!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_rename_no_column_defined', "Cột (Column) %s không được define trong bảng (Table) %s để thực hiện thay đổi tên", implode(", ", $columns), $table);
                    $result              = false;
                    continue;
                }

                // Check if columns want to drop exists
                // $intersectCols = array_intersect($columns, $this->__columns[$table]);ddd($intersectCols,$columns, $this->__columns[$table]);
                // if (count($columns) != count($intersectCols)) {
                //     $notExistColumns     = array_diff($columns, $intersectCols);
                //     $this->__errorMsgs[] = $this->__buildMessage('install_drop_column_not_exists', "Cột (Column) %s không tồn tại để drop", implode(", ", $notExistColumns));
                //     $result              = false;
                //     continue;
                // }

                // Start building drop columns queries
                // foreach ($this->__dropColumns as $dcTables) {
                //     foreach ($dcTables as $dcTable => $dcColumns) {
                //         if ($dcTable != $table) {
                //             continue;
                //         }
                //
                //         $intersectDropColumns = array_intersect($dcColumns, $diffDropColumns);
                //         if (count($intersectDropColumns) > 0) {
                // $columnString = "DROP COLUMN `" . implode("`, DROP COLUMN `", $columns) . "`";//ddd($columnString);
                // $sqlTable          = $this->__getQuery('alter_table');
                // $this->__queries[] = sprintf($sqlTable, $table, $columnString);
                //         }
                //
                //     }
                // }

                $dropColumns[$table] = $columns;
            }
        }

        return array(
            'type' => $result,
            'data' => $dropColumns
        );
    }

    /**
     * Getting list of modify columns.
     * @param  array $tables           - List of tables to validate if columns existed in tables.
     * @param  array $argModifyColumns - List of columns need to modify.
     * @return array (
     *        'type' => boolean,
     *        'data' => array of columns name
     * )
     */
    private function __getModifyColumnsFromVersions($tables, $versionKeys) {
        $modifyColumns = array();
        $result        = true;

        if(empty($this->__modifyColumns))
            return array(
                'type' => $result,
                'data' => $modifyColumns
            );

        $intersectModifyColumns = array_intersect_key($this->__modifyColumns, $versionKeys);
        // ddd($intersectModifyColumns);
        foreach ($intersectModifyColumns as $version => $tbls) {
            foreach ($tbls as $table => $columns) {
                // Check if the table exists
                if (!in_array($table, $tables)) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_modify_column_no_table', "Bảng (Table) %s không tồn tại để chỉnh sửa cột (Column) %s", $table, implode(", ",array_keys($columns)));
                    $result              = false;
                    continue;
                }

                // Check if there is any columns of table
                if (!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_modify_no_column_defined', "Bảng (Table) %s cần chỉnh sửa không tồn tại cột nào", $table);
                    $result              = false;
                    continue;
                }

                // foreach ($columns as $column => $definition) {
                //     // Check if columns want to drop exists
                //     if (!in_array($column, $this->__columns[$table])) {
                //         $this->__errorMsgs[] = $this->__buildMessage('install_modify_column_not_exists', "Cột (Column) %s không tồn tại để chỉnh sửa", $column);
                //         $result              = false;
                //         continue;
                //     }
                //
                //     $modifyColumns[$table][$column]           = $definition;
                // }
                $modifyColumns[$table] = $columns;
            }
        }

        return array(
            'type' => $result,
            'data' => $modifyColumns,
        );
    }

    private function __getRenameColumnsFromVersions($tables, $versionKeys)
    {
        // Getting rename columns just with version need to upgrade
        $result = true;
        $renameColumns = array(
            // 'old' => array(),
            // 'new' => array()
        );

        if(empty($this->__renameColumns)) return array(
            'type' => true,
            'data' => $renameColumns
        );

        $intersectRenameColumns = array_intersect_key($this->__renameColumns, $versionKeys);
        // $renameColumnsResult    = $this->__getRenameColumns($fullTables, $intersectRenameColumns);
        // if ($renameColumnsResult['type'] === false) {
        //     $result = false;
        // }
        // $renameColumns = $renameColumnsResult['data'];
        // ddd($intersectRenameColumns,$this->__renameColumns,$versionKeys);
        foreach ($intersectRenameColumns as $version => $tbls) {
            // Ignore previous versions
            // if(!in_array($version, $versionKeys)) continue;

            foreach ($tbls as $table => $column) {
                // Check if the table exists
                if (!in_array($table, $tables)) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_rename_column_no_table', "Bảng (Table) %s không tồn tại để thay đổi tên cột (Column) %s", $table, current($columns)[0]);
                    $result              = false;
                    continue;
                }

                // Check if table there is any columns of table
                if (!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_rename_no_column_defined', "Cột (Column) %s không được define trong bảng (Table) %s để thực hiện thay đổi tên");
                    $result              = false;
                    continue;
                }

                $renameColumns[$table] = array();
                $renameColumns[$table] += $column;
                // foreach ($columns as $column) {
                //     // Check if columns want to drop exists
                //     // if (!in_array($column[0], $this->__columns[$table])) {
                //     //     $this->__errorMsgs[] = $this->__buildMessage('install_rename_column_not_exists', "Cột (Column) %s không tồn tại để thay đổi tên", $column[0]);
                //     //     $result              = false;
                //     //     continue;
                //     // }
                //
                //     $renameColumns['old']           += array($column[0]);
                //     $renameColumns['new'][$column[0]] = $column[1];
                //     // $columnString[] = "CHANGE COLUMN `".$column[0]."` `".$column[1]."` ".$this->__getColumnDefinition($column[1],$table);
                //     // ddd($columnString);
                // }

                // Start building rename columns queries
                // foreach ($this->__renameColumns as $rcTables) {
                //     foreach ($rcTables as $rcTable => $rcColumns) {
                //         if ($rcTable != $table) {
                //             continue;
                //         }
                //
                //         foreach ($rcColumns as $rcColumn) {
                //             if (!in_array($rcColumn[0], $diffRenameColumns)) {
                //                 continue;
                //             }
                //
                //             $columnType  = $this->__columnProperties[$rcColumn[0]]['type'];
                //             $columnLimit = $this->__columnProperties[$rcColumn[0]]['limit'];
                //             // ddd($this->__columnProperties[$rcColumn[0]]['limit']);
                //             $sqlRename = "CHANGE COLUMN `" . implode("` `", $rcColumn) . "` " . $columnType;
                //             $sqlRename .= empty($columnLimit) ? "" : "(" . $columnLimit . ")";
                //             $columnStrings[] = $sqlRename;
                //         }
                //     }
                // }
                // $sqlTable          = $this->__getQuery('alter_table');
                // $this->__queries[] = sprintf($sqlTable, $table, implode(", ",$columnString));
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
    public function validateUpgrade($fromVersion)
    {
        $result = true;
        // $fromVersion = "1.1";
        list($fMajor, $fMinor) = VSArray::getVersion($fromVersion);

        // Extracting version need to upgrade
        $versionKeys = array();
        foreach ($this->__versionMajors as $k => $versionMajor) {
            if ($versionMajor >= $fMajor) {
                foreach ($this->__versionMinors[$versionMajor] as $kn => $versionMinor) {
                    if ($versionMinor > $fMinor) {
                        $versionKeys[intval($versionMajor . $versionMinor)] = intval($versionMajor . $versionMinor);
                    }

                }
            }
        }

        // No later version
        if (count($versionKeys) < 1) {
            return true;
        }

        // Getting tables
        $tables     = array(); // List of tables from current module version
        $oldTables  = array(); // List of old tables
        $fullTables = array(); // List of full tables
        foreach ($this->__tables as $vKey => $tbls) {
            if (in_array($vKey, $versionKeys)) {
                $tables = array_merge($tables,$tbls);
            } else {
                $oldTables = array_merge($oldTables,$tbls);
            }

            $fullTables = array_merge($fullTables,$tbls);
        }
        $tables = array_unique($tables);
        $oldTables = array_unique($oldTables);
        $fullTables = array_unique($fullTables);

        // Determine new tables that need to create
        $newTables = array_diff($tables, $oldTables);

        // Build new table queries
        $tblResult = $this->__buildCreateTableQueries($newTables);//, $dropColumns, $renameColumns);
        if ($tblResult === false) {
            $result = $tblResult;
        }

        // Build queries for drop columns
        // $dropResult = $this->__buildDropColumnQueries($fullTables, $versionKeys);
        // if ($dropResult === false) {
        //     $result = $dropResult;
        // }
        //
        // // Build queries for rename columns
        // $renameResult = $this->__buildRenameColumnQueries($fullTables,$versionKeys);
        // if($renameResult === false) {
        //     $result = $renameResult;
        // }

        // Build queries for table need to alter
        $alterTables = array_diff($tables, $newTables);
        // ddd($alterTables);
        $alterResult = $this->__buildAlterTableQueries($versionKeys, $alterTables, $fullTables);//, $dropColumns, $renameColumns);
        if ($alterResult === false) {
            $result = $alterResult;
        }

        // Build queries for modify columns
        // $modifyResult = $this->__buildModifyColumnQueries();
        // ddd($this->__queries);

        return $result;
    }

    // private function __buildModifyColumnQueries() {
    //     $result = true;
    //
    //     // Getting column will be modify in all versions
    //     $modifyColumns = array();
    //     $modifyColumnsResult = $this->__getModifyColumns($this->__modifyColumns);
    //     if($modifyColumnsResult['type'] === false) {
    //         $result = false;
    //     }
    //
    //     $modifyColumns = $modifyColumnsResult['data'];
    //     foreach($modifyColumns as $table => $modifies) {
    //         $sqlModify = "";
    //         foreach($modifies as $column => $definition) {
    //             $sqlModify .= "MODIFY `".$column."` ".$definition.", ";
    //         }
    //         $sqlModify = trim($sqlModify,", ");
    //         $sqlAlter = $this->__getQuery('alter_table');
    //         $this->__queries[] = sprintf($sqlAlter,$table,$sqlModify);
    //     }
    //
    //     return $result;
    // }


    /**
     * Get current columns in a table.
     * @param $table - Table want to get columns.
     * @return array - name of columns.
     */
    private function __getCurrentColumns($table)
    {
        $result = $this->__pdo->query(sprintf($this->__getQuery('get_columns'), $table));

        $columns = array();
        foreach ($result as $field) {
            $columns[] = $field['Field'];
        }

        return $columns;
    }

    /**
     * Get current index existed in a table.
     * @param  string $table - Table name to get its index.
     * @return array        - List of index.
     */
    private function __getCurrentIndex($table)
    {
        $result = $this->__pdo->query(sprintf($this->__getQuery('get_index'), $table));

        $indexs = array();
        foreach ($result as $index) {
            if ($index['Key_name'] == 'PRIMARY'
                || strpos($index['Key_name'], '_ibfk') !== false) {
                continue;
            }

            $indexs[] = $index['Key_name'];
        }

        return $indexs;
    }

    private function __getForeignKeys($table)
    {
        $result = $this->__pdo->query(sprintf($this->__getQuery('get_key'), $table));

        $keys = array();
        foreach ($result as $index) {
            $keys[] = $index['COLUMN_NAME'];
        }

        return $keys;
    }

    private function __buildAlterTableQueries($versionKeys, $tables, $fullTables)//, $dropColumns, $renameColumns)
    {
        $result = true;

        // Get drop columns
        $dropResult = $this->__getDropColumnsFromVersions($fullTables, $versionKeys);
        if ($dropResult['type'] === false) {
            $result = $dropResult['type'];
        }
        $dropColumns = $dropResult['data'];
        // ddd($dropColumns);
        // Get rename columns
        $renameResult = $this->__getRenameColumnsFromVersions($fullTables,$versionKeys);
        if($renameResult['type'] === false) {
            $result = $renameResult['type'];
        }
        $renameColumns = $renameResult['data'];
        // ddd($renameColumns);

        // Get modify columns
        $modifyResult = $this->__getModifyColumnsFromVersions($fullTables, $versionKeys);
        if($modifyResult['type'] === false) {
            $result = $modifyResult['type'];
        }
        $modifyColumns = $modifyResult['data'];

        // Connecting database to get table schema
        $this->__connectDB();

        // Declare diff drop columns for later use
        // $diffDropColumns = $dropColumns;
        // Declare diff rename columns for later use
        // $diffRenameColumns = array();
        // if (!empty($renameColumns)) {
        //     $diffRenameColumns = $renameColumns['old'];
        // } else {
        //     $renameColumns['old'] = array();
        //     $renameColumns['new'] = array();
        // }

        foreach ($tables as $table) {
            // Getting current columns
            $currentColumns = $this->__getCurrentColumns($table);
            // Getting new columns
            $newColumns        = array_diff($this->__columns[$table], $currentColumns);
            // $diffDropColumns   = array_diff($dropColumns, $newColumns);
            // $diffRenameColumns = array_diff($diffRenameColumns, $newColumns);
            // Start alter table
            $columnStrings = array();
            foreach ($newColumns as $column) {
                // Ignore if this column will be drop on later version
                // if (in_array($column, $dropColumns)) {
                //     continue;
                // }
                // Ignore if this column will be reanem on later versions
                if(isset($renameColumns[$table])) {
                    if(in_array($column, $renameColumns[$table])) continue;
                }

                if (empty($this->__columnProperties[$column]['type'])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_column_no_type', "Cột (Column) thuộc bảng (Table) %s chưa xác định kiểu dữ liệu", $column, $table);
                    $result              = false;
                    continue;
                }

                // Build add column query
                $sqlCol = $this->__buildAddColumn($column, $table);

                // If this column will be change name later, replace it
                // if (in_array($column, $renameColumns['old'])) {
                //     $sqlCol = str_replace($column, $renameColumns['new'][$column], $sqlCol);
                // }

                if (!empty($sqlCol)) {
                    $columnStrings[] = "ADD COLUMN " . $sqlCol;
                }
            }

            // Build drop columns queries
            if(isset($dropColumns[$table])) {
                foreach($dropColumns[$table] as $column) {
                    $columnStrings[] = "DROP COLUMN ".$column;
                }
            }

            // Build rename columns queries
            if(isset($renameColumns[$table])) {
                foreach($renameColumns[$table] as $oldName => $newName) {
                    $columnStrings[] = "CHANGE ".$oldName." ".$newName." ".$this->__getColumnDefinition($newName, $table);
                }
            }

            if(isset($modifyColumns[$table])) {
                foreach($modifyColumns[$table] as $column) {
                    $columnStrings[] = "MODIFY ".$column." ".$this->__getColumnDefinition($column, $table);
                }
            }

            if(isset($this->__indexs[$table])) {
                // Getting current columns
                $resultIndex = $this->__getCurrentIndex($table);
                // ddd($this->__indexs,$resultIndex);
                // Getting new columns
                $newIndex = array_diff($this->__indexs[$table]['name'], $resultIndex);
                // ddd($newIndex);
                // Adding index
                foreach ($newIndex as $indexKey => $index) {
                    if(in_array($table."_".$index, $renameColumns[$table])) continue;

                    $iColumns = $this->__indexs[$table]['index'][$indexKey];
                    // if (count(array_intersect($dropColumns, $iColumns)) > 0) {
                    //     continue;
                    // }

                    $sqlIndex = $this->__buildAddIndex($table, $indexKey, $iColumns);
                    if ($sqlIndex === false) {
                        $result = false;
                        continue;
                    }

                    // If this column will be change name later, replace it
                    // $intersectColumnsIndex = array_intersect($iColumns, $renameColumns['old']);
                    // if (count($intersectColumnsIndex) > 0) {
                    //     foreach ($intersectColumnsIndex as $interColumn) {
                    //         $sqlIndex = str_replace($interColumn, $renameColumns['new'][$interColumn], $sqlIndex);
                    //     }
                    // }

                    $columnStrings[] = "ADD " . $sqlIndex;
                }
            }
            // ddd($this->__foreignKeys);
            // Adding foreign keys
            if (isset($this->__foreignKeys[$table])) {
                // Getting current foreign keys
                $resultKeys = $this->__getForeignKeys($table);
                // Getting new foreign key
                $intersectFK = array_intersect($this->__foreignKeys[$table]['key'], $resultKeys);
                // ddd($this->__foreignKeys[$table]['key'], $resultKeys);
                foreach ($intersectFK as $keyFK => $v) {
                    unset($this->__foreignKeys[$table]['key'][$keyFK]);
                    unset($this->__foreignKeys[$table]['table'][$keyFK]);
                    unset($this->__foreignKeys[$table]['column'][$keyFK]);
                    unset($this->__foreignKeys[$table]['delete'][$keyFK]);
                    unset($this->__foreignKeys[$table]['update'][$keyFK]);
                }
                if (count($this->__foreignKeys[$table]['key'])) {
                    $fkResult = $this->__buildForeignKey($table);//, $dropColumns, $renameColumns);
                    if ($fkResult !== false) {
                        $fkStrings     = "ADD " . implode(", ADD ", $fkResult);
                        $columnStrings = array_merge($columnStrings, explode(",", $fkStrings));
                    } else {
                        $result = $fkResult;
                    }

                }
            }

            $sqlTable          = $this->__getQuery('alter_table');
            $this->__queries[] = sprintf($sqlTable, $table, implode(", ", $columnStrings));
        }

        $this->__disconnectDB();

        return $result;
    }

    /**
     * Validate table schema for installation and building query.
     */
    public function validateInstall()
    {
        $result = true;

        // No schema for any version? No need to do anything
        if (count($this->__versionMajors) < 1) {
            return true;
        }
        // Getting tables
        $tables = array();
        foreach ($this->__tables as $version) {
            $tables = array_merge($tables,$version);
        }
        $tables = array_unique($tables);

        // There is no tables? No need to do anything
        if (count($tables) < 1) {
            return true;
        }

        // Getting columns will be drop in all versions
        // $dropColumns       = array();
        // $dropColumnsResult = $this->__getDropColumns($tables, $this->__dropColumns);
        // if ($dropColumnsResult['type'] === false) {
        //     $result = false;
        // }

        // $dropColumns = $dropColumnsResult['data'];
        //
        // // Getting column will be rename in all versions
        // $renameColumns       = array();
        // $renameColumnsResult = $this->__getRenameColumns($tables, $this->__renameColumns);
        // if ($renameColumnsResult['type'] === false) {
        //     $result = false;
        // }
        //
        // $renameColumns = $renameColumnsResult['data'];

        // Build table queries
        $tblResult = $this->__buildCreateTableQueries($tables);//, $dropColumns, $renameColumns);
        if ($tblResult === false) {
            $result = $tblResult;
        }

        // Build queries for modify columns
        // $modifyResult = $this->__buildModifyColumnQueries();
        // if($modifyResult === false) {
        //     $result = $modifyResult;
        // }

        return $result;
    }

    private function __buildCreateTableQueries($tables)//, $dropColumns, $renameColumns)
    {
        $result = true;

        foreach ($tables as $table) {
            // // Table must have primary
            // if (!isset($this->__primaries[$table])) {
            //     $this->__errorMsgs[] = $this->__buildMessage('install_table_no_primary', "Bảng (Table) %s không có khoá chính (Primary Key)", $table);
            //     $result              = false;
            //     continue;
            // }

            $columnStrings = array();
            foreach ($this->__columns[$table] as $column) {
                if (empty($this->__columnProperties[$column]['type'])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_column_no_type', "Cột (Column) thuộc bảng (Table) %s chưa xác định kiểu dữ liệu", $column, $table);
                    $result              = false;
                    continue;
                }

                // // Ignore if this column will be drop on later version
                // if (in_array($column, $dropColumns)) {
                //     continue;
                // }

                // Build add column query
                $sqlCol = $this->__buildAddColumn($column, $table);

                // If this column will be change name later, replace it
                // if (isset($renameColumns['old'])) {
                //     if (in_array($column, $renameColumns['old'])) {
                //         $sqlCol = str_replace($column, $renameColumns['new'][$column], $sqlCol);
                //     }
                // }

                if (!empty($sqlCol)) {
                    $columnStrings[] = $sqlCol;
                }

            }

            // Adding primary key
            if (isset($this->__primaries[$table])) {
                $columnStrings[] = "PRIMARY KEY (`" . $this->__primaries[$table] . "`)";
            }
            // Adding index
            if (isset($this->__indexs[$table])) {
                foreach ($this->__indexs[$table]['index'] as $indexKey => $iColumns) {
                    // if (count(array_intersect($dropColumns, $iColumns)) > 0) {
                    //     continue;
                    // }

                    $sqlIndex = $this->__buildAddIndex($table, $indexKey, $iColumns);
                    if ($sqlIndex === false) {
                        $result = false;
                        continue;
                    }

                    // If this column will be change name later, replace it
                    // if (isset($renameColumns['old'])) {
                    //     $intersectColumnsIndex = array_intersect($iColumns, $renameColumns['old']);
                    //     if (count($intersectColumnsIndex) > 0) {
                    //         foreach ($intersectColumnsIndex as $interColumn) {
                    //             $sqlIndex = str_replace($interColumn, $renameColumns['new'][$interColumn], $sqlIndex);
                    //         }
                    //     }
                    // }

                    $columnStrings[] = $sqlIndex;
                }
            }

            // Adding foreign keys
            if (isset($this->__foreignKeys[$table])) {
                $fkResult = $this->__buildForeignKey($table);//, $dropColumns, $renameColumns);
                if ($fkResult !== false) {
                    $columnStrings = array_merge($columnStrings, $fkResult);
                } else {
                    $result = $fkResult;
                }

            }

            $sqlTable          = $this->__getQuery('create_table');
            $this->__queries[] = sprintf($sqlTable, $table, implode(", ", $columnStrings));
        }

        return $result;
    }

    private function __buildForeignKey($table)//, $dropColumns, $renameColumns)
    {
        $refTables = array();
        $fkStrings = array();
        $result    = true;

        foreach ($this->__foreignKeys[$table]['key'] as $kFK => $foreignKey) {
            // If this column as foreign key will be drop later
            // if (in_array($foreignKey, $dropColumns)) {
            //     continue;
            // }

            // Check if there are two foreign keys point to same table
            $refTable = $this->__foreignKeys[$table]['table'][$kFK];

            if (in_array($refTable, $refTables)) {
                $this->__errorMsgs[] = $this->__buildMessage('install_ref_table_duplicate', "Không thể có hơn 1 khoá ngoại (Foreign Key) tham chiếu đến cùng 1 bảng (Table) %s", $refTable);
                $result              = false;
                continue;
            }

            $refTables[] = $refTable;

            // Check if column in current module exist to make it as foreign key
            if (!in_array($foreignKey, $this->__columns[$table])) {
                $this->__errorMsgs[] = $this->__buildMessage('install_foreign_keys_not_exist', "Cột (Column) %s không tồn tại để thiết lập Khoá ngoại (Foreign Key)", $foreignKey);
                $result              = false;
                continue;
            }

            $dependentExist = false;
            if (in_array($refTable, $this->__dependentTables)) {
                $dependentExist = true;
            }

            // Check if reference table exist in columns array
            $refCol = $this->__foreignKeys[$table]['column'][$kFK];
            if (!isset($this->__columns[$refTable])) {
                // If not checking in dependencies
                if ($dependentExist === false) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_ref_table_not_exist', "Bảng tham chiếu (Reference Table) %s không tồn tại", $refTable);
                    $result              = false;
                    continue;
                }
                // If dependencies table exist, check if it has reference column
                if (!in_array($refCol, $this->__dependentColumns[$refTable])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_reference_keys_not_exist', "Khoá ngoại (Foreign Key) %s không tồn tại", $refCol);
                    $result              = false;
                    continue;
                }
            }
            // reference table exist in column array but not ref column does not exist
            elseif (!in_array($refCol, $this->__columns[$refTable])) {
                // Check it in dependent columns
                if (!in_array($refCol, $this->__dependentColumns[$refTable])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_reference_keys_not_exist', "Khoá ngoại (Foreign Key) %s không tồn tại", $refCol);
                    $result              = false;
                    continue;
                }
            }

            // Check data type of both column match
            $dataTypeCheck        = true;
            $foreignKeyProperties = $this->__columnProperties[$foreignKey];
            $refColumnProperties  = $this->__columnProperties[$foreignKey];
            foreach ($foreignKeyProperties as $kFKP => $property) {
                if ($property != $refColumnProperties[$kFKP]) {
                    $dataTypeCheck = false;
                    break;
                }
            }

            if ($dataTypeCheck === false) {
                $this->__erorrMsgs[] = $this->__buildMessage('install_keys_not_match', "Dữ liệu của %s, %s không đồng bộ để thiết lập foreign key", $foreignKey, $refCol);
                $result              = false;
                continue;
            }

            $sqlForeignKey = $this->__getForeignKeySQLString($table, $kFK);
            // Replace if there are columns renamed in later version
            // if (isset($renameColumns['old'])) {
            //     if (in_array($foreignKey, $renameColumns['old'])) {
            //         $sqlForeignKey = str_replace($foreignKey, $renameColumns['new'][$foreignKey], $sqlForeignKey);
            //     }
            //
            //     if (in_array($refCol, $renameColumns['old'])) {
            //         $sqlForeignKey = str_replace($refCol, $renameColumns['new'][$refCol], $sqlForeignKey);
            //     }
            // }

            $fkStrings[] = $sqlForeignKey;
        }

        if ($result === false) {
            return $result;
        }

        return $fkStrings;
    }

    private function __getForeignKeySQLString($table, $key)
    {
        // Foreign Key name
        $fkName = $table . "_ibfk" . $key;
        // Column as foreign keys
        $fk = "`" . $this->__foreignKeys[$table]['key'][$key] . "`";
        // Reference table
        $ref = $this->__foreignKeys[$table]['table'][$key];
        // Reference columns
        $refCol = "`" . $this->__foreignKeys[$table]['column'][$key] . "`";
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
        if (count($intersectColumns) != count($indexColumns)) {
            $indexColumn         = current(array_diff($indexColumns, $intersectColumns));
            $this->__errorMsgs[] = $this->__buildMessage('install_column_index_not_exist', "Cột (column) %s không tồn tại để thiết lập chỉ mục (index)", $indexColumn);
            return false;
        }

        if (isset($this->__indexs[$table]['type'][$indexKey])) {
            if ($this->__indexs[$table]['type'][$indexKey] == 'FULLTEXT') {
                // Checking if column is valid for fulltext index
                $validFullText = false;
                $indexColumn   = "";
                foreach ($indexColumns as $iv) {
                    if (strpos($this->__columnProperties[$iv]['type'], 'CHAR') !== false
                        || strpos($this->__columnProperties[$iv]['type'], 'TEXT') !== false) {
                        $validFullText = true;
                        continue;
                    } else {
                        $validFullText = false;
                        $indexColumn   = $iv;
                        break;
                    }
                }
                if ($validFullText == false) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_column_index_invalid_fulltext', "Cột (column) %s không thể được lập chỉ mục (index) với định dạng FULLTEXT", $indexColumn);
                    return false;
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

    private function __getColumnDefinition($column="", $table="") {
        if(empty($column)) return '';

        $colDefinition = $this->__columnProperties[$column]['type'];

        // Check if this column is string type
        $stringType = false;
        if (strpos($this->__columnProperties[$column]['type'], 'CHAR') !== false
            || strpos($this->__columnProperties[$column]['type'], 'TEXT') !== false) {
            $stringType = true;
        }

        // Limit string
        if (!empty($this->__columnProperties[$column]['limit'])) {
            $colDefinition .= "(" . $this->__columnProperties[$column]['limit'] . ")";
        }
        // Unsign string
        if (!empty($this->__columnProperties[$column]['unsigned'])) {
            // String type cannot be unsigned
            if ($stringType === true) {
                $this->__errorMsgs[] = $this->__buildMessage('install_column_type_unsigned_invalid', "Cột (Column) %s với kiểu dữ liệu TEXT, CHAR, VARCHAR không phù hợp với thuộc tính UNSIGNED", $column);
                return false;
            } else {
                $colDefinition .= " UNSIGNED";
            }
        }
        // Not null string
        if (!empty($this->__columnProperties[$column]['notnull'])) {
            $colDefinition .= " NOT NULL";
        }
        // Primary must be not null and auto increment
        elseif (isset($this->__primaries[$table])) {
            if ($this->__primaries[$table] == $column) {
                $colDefinition .= " NOT NULL AUTO_INCREMENT";
            }
        }
        // Default value string
        if (!empty($this->__columnProperties[$column]['default'])) {
            // Text type cannot have default value
            if (strpos($this->__columnProperties[$column]['type'], 'TEXT') !== false) {
                $this->__errorMsgs[] = $this->__buildMessage('install_column_default_invalid', "Cột (Column) %s với kiểu BLOB/TEXT không phù hợp với thuộc tính DEFAULT", $column);
                return false;
            }

            $colDefinition .= " DEFAULT ";
            if ($stringType) {
                $colDefinition .= "'" . $this->__columnProperties[$column]['default'] . "'";
            } else {
                $colDefinition .= $this->__columnProperties[$column]['default'];
            }

        }
        // On update string
        if (!empty($this->__columnProperties[$column]['onupdate'])) {
            $colDefinition .= ' ON UPDATE ' . $this->__columnProperties[$column]['onupdate'];
        }
        // Comment string
        if (!empty($this->__columnProperties[$column]['comment'])) {
            $colDefinition .= " COMMENT '" . $this->__columnProperties[$column]['comment'] . "'";
        }

        return $colDefinition;
    }

    /**
     * Build the column query part for creating table, adding column to table.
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
        $sqlCol .= " ".$this->__getColumnDefinition($column, $table);

        return $sqlCol;
    }

    private function __getQuery($queryType = "")
    {
        if (empty($queryType)) {
            return;
        }

        $sqlArray = array(
            'create_table'    => "CREATE TABLE IF NOT EXISTS `" . TABLE_PREFIX . "%s` (%s) COLLATE='utf8_general_ci' ENGINE=InnoDB AUTO_INCREMENT=1",
            'alter_table'     => "ALTER TABLE `" . TABLE_PREFIX . "%s` %s",
            'drop_table'      => "DROP TABLE IF EXISTS %s",
            'add_foreign_key' => "CONSTRAINT `" . TABLE_PREFIX . "%s` FOREIGN KEY (%s) REFERENCES `" . TABLE_PREFIX . "%s` (%s) ON DELETE %s ON UPDATE %s",
            'get_columns'     => "DESC " . TABLE_PREFIX . "%s",
            'get_index'       => "SHOW INDEX FROM `" . TABLE_PREFIX . "%s`",
            'get_key'         => "SELECT * FROM information_schema.KEY_COLUMN_USAGE WHERE table_schema = '".VSConfig::getDatabase('database', 'backend')."' AND table_name='" . TABLE_PREFIX . "%s' AND referenced_table_name IS NOT NULL",
        );

        return $sqlArray[$queryType];
    }

    public function modifyColumn($column="") {
        if(empty($column)) {
            throw new VSException(__METHOD__." - Column name cannot be empty");
        }

        $versionKey = $this->__getVersionKey();
        $tableKey = $this->__getTableKey();

        $fieldName = $tableKey."_".$column;

        if(isset($this->__primaries[$tableKey])) {
            if($this->__primaries[$tableKey] == $fieldName) {
                throw new VSException(__METHOD__." - Could not modify primary key");
            }
        }

        $key = array_search($fieldName, $this->__columns[$tableKey]);
        // Do nothing if column does not exist
        if($key === false) return $this;

        $this->__modifyColumns[$versionKey][$tableKey][] = $fieldName;

        // Make sure modifying is on
        $this->__isModifying = true;
        $this->__isRenaming = false;

        return $this;
    }

    /**
     * Rename column of a table.
     * @param  string $old   - Old or current field name want to rename.
     * @param  string $new   - New field name.
     */
    public function renameColumn($old = "", $new = "")
    {
        if (empty($old) || empty($new)) {
            throw new Exception(__METHOD__." - Old and new column name cannot be empty");
        }

        $versionKey = $this->__getVersionKey();
        $tableKey = $this->__getTableKey();
        $oldName    = $tableKey . "_" . $old;
        $newName    = $tableKey . "_" . $new;

        if(isset($this->__primaries[$tableKey])) {
            if ($this->__primaries[$tableKey] == $oldName) {
                throw new Exception(__METHOD__." - Could not rename primary key");
            }
        }

        $key = array_search($oldName, $this->__columns[$tableKey]);
        // Do nothing if column does not exist
        if($key === false) return $this;

        $this->__renameColumns[$versionKey][$tableKey][$oldName] = $newName;

        // Change if field name is in column array
        $this->__columns[$tableKey][$key] = $newName;
        // Change in column properties
        if(isset($this->__columnProperties[$oldName])) {
            $this->__columnProperties[$newName] = $this->__columnProperties[$oldName];
            unset($this->__columnProperties[$oldName]);
        }

        // Change in index
        foreach($this->__indexs[$tableKey]['index'] as $key => $value) {
            if(in_array($oldName,$value)) {
                if(count($value) < 2) {
                    $this->__indexs[$tableKey]['index'][$key] = array($newName);
                    $this->__indexs[$tableKey]['name'][$key] = $new;
                }
                else {
                    $k = array_search($oldName,$this->__indexs[$tableKey]['index'][$key]);
                    if($k !== false)
                        $this->__indexs[$tableKey]['index'][$key][$k] = $new;
                }
            }
        }

        foreach($this->__foreignKeys as $key => $table) {
            $k = array_search($oldName,$table['column']);
            if($k !== false) {
                $this->__foreignKeys[$key]['column'][$k] = $newName;
            }
        }

        $this->__isRenaming = true;
        $this->__isModifying = false;

        return $this;
    }

    /**
     * Drop column of a table.
     * @param  string $field - Column name or field want to drop.
     * @return VSInstallerData - This object.
     */
    public function dropColumn($field = "")
    {
        if (empty($field)) {
            throw new Exception(__METHOD__." - Column name cannot be empty");
        }

        $versionKey = $this->__getVersionKey();
        $tableKey = $this->__getTableKey();

        $fieldName  = $tableKey . "_" . $field;

        $key = array_search($fieldName, $this->__columns[$tableKey]);
        // No need to do other process if column want to drop does not exist
        if($key === false) return $this;

        $this->__dropColumns[$versionKey][$tableKey][] = $fieldName;

        // Unset if field name is in primary
        if(in_array($fieldName, $this->__primaries)) unset($this->__primaries[$tableKey]);
        // Unset if field name is in column array
        unset($this->__columns[$tableKey][$key]);
        // Unset in column properties
        if(isset($this->__columnProperties[$fieldName])) unset($this->__columnProperties[$fieldName]);
        // Unset in index
        foreach($this->__indexs[$tableKey]['index'] as $key => $value) {
            if(in_array($fieldName,$value)) {
                if(count($value) < 2) {
                    unset($this->__indexs[$tableKey]['index'][$key]);
                    unset($this->__indexs[$tableKey]['name'][$key]);
                    unset($this->__indexs[$tableKey]['type'][$key]);
                }
                else {
                    $k = array_search($fieldName,$this->__indexs[$tableKey]['index'][$key]);
                    if($k !== false)
                        unset($this->__indexs[$tableKey]['index'][$key][$k]);
                }
            }
        }

        foreach($this->__foreignKeys as $key => $table) {
            $k = array_search($fieldName,$table['column']);
            if($k !== false) {
                unset($this->__foreignKeys[$key]['key'][$k]);
                unset($this->__foreignKeys[$key]['table'][$k]);
                unset($this->__foreignKeys[$key]['column'][$k]);
                unset($this->__foreignKeys[$key]['delete'][$k]);
                unset($this->__foreignKeys[$key]['update'][$k]);
            }
        }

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
        $this->__foreignKeys[$tableKey]['column'][] = $refTable . "_" . $refColumn;

        return $this;
    }

    /**
     * Add index to current table.
     * @param  mixed $index - String or array of field name to index.
     * @param  mixed $name  - String or array of field name for index name.
     */
    public function addIndex($index = "", $name = "")
    {
        $tableKey = $this->__getTableKey();

        $setIndex = null;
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

    /**
     * Get current MySQL index key.
     * @return string - Key of current index.
     */
    public function __getIndexKey()
    {
        $tableKey = $this->__getTableKey();
        return key($this->__indexs[$tableKey]['index']);
    }

    /**
     * Set ON UPDATE action to current foreign key.
     * @param  string $value - Value of ON UPDATE.
     */
    public function onUpdate($value = "")
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['onupdate'] = $value;
        return $this;
    }

    /**
     * Shortcut to set MEDIUMTEXT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setMediumText()
    {
        $this->setType(null, 'MEDIUMTEXT');
        return $this;
    }

    /**
     * Shortcut to set TINYTEXT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setTinyText()
    {
        $this->setType(null, 'TINYTEXT');
        return $this;
    }

    /**
     * Shortcut to set LONGTEXT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setLongText()
    {
        $this->setType(null, 'LONGTEXT');
        return $this;
    }

    /**
     * Shortcut to set TEXT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setText($limit = null)
    {
        $this->setType($limit, 'TEXT');
        return $this;
    }

    /**
     * Shortcut to set VARCHAR data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setVarchar($limit = null)
    {
        $this->setType($limit, 'VARCHAR');
        return $this;
    }

    /**
     * Shortcut to set CHAR data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setChar($limit = null)
    {
        $this->setType($limit, 'CHAR');
        return $this;
    }

    /**
     * Shortcut to set TIME data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setTime($limit = null)
    {
        $this->setType($limit, 'TIME');
        return $this;
    }

    /**
     * Shortcut to set TIMESTAMP data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setTimeStamp($limit = null)
    {
        $this->setType($limit, 'TIMESTAMP');
        return $this;
    }

    /**
     * Shortcut to set YEAR data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setYear($limit = null)
    {
        $this->setType($limit, 'YEAR');
        return $this;
    }

    /**
     * Shortcut to set DATETIME data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setDateTime($limit = null)
    {
        $this->setType($limit, 'DATETIME');
        return $this;
    }

    /**
     * Shortcut to set DATE data type.
     */
    public function setDate()
    {
        $this->setType(null, 'DATE');
        return $this;
    }

    /**
     * Shortcut to set DOUBLE data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setDouble($limit = "9,6")
    {
        $this->setType($limit, 'DOUBLE');
        return $this;
    }

    /**
     * Shortcut to set FLOAT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setFloat($limit = "9,6")
    {
        $this->setType($limit, 'FLOAT');
        return $this;
    }

    /**
     * Shortcut to set MEDIUMINT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setMediumInt($limit = 8)
    {
        $this->setType($limit, 'MEDIUMINT');
        return $this;
    }

    /**
     * Shortcut to set SMALLINT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setSmallInt($limit = 6)
    {
        $this->setType($limit, 'SMALLINT');
        return $this;
    }

    /**
     * Shortcut to set TINYINT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setTinyInt($limit = 4)
    {
        $this->setType($limit, 'TINYINT');
        return $this;
    }

    /**
     * Shortcut to set BIGINT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setBigInt($limit = 20)
    {
        $this->setType($limit, 'BIGINT');
        return $this;
    }

    /**
     * Shortcut to set INT data type.
     * @param  integer $limit - Data type lenght
     */
    public function setInt($limit = 11)
    {
        $this->setType($limit);
        return $this;
    }

    /**
     * Set default value to current column.
     * @param  string $value - Default value.
     */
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

    /**
     * Set current column data type.
     * @param  integer $limit - Length of column.
     * @param  string  $type  - Data type.
     */
    public function setType($limit = 4, $type = "INT")
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['type'] = $type;
        if ($limit) {
            $this->__columnProperties[$columnKey]['limit'] = $limit;
        }

        return $this;
    }

    /**
     * Add comment to current column.
     * @param  string $comment - Comment string.
     */
    public function addComment($comment = "")
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['comment'] = $comment;

        return $this;
    }

    /**
     * Make current column to ZERO FILL.
     */
    public function zerofill()
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['zerofill'] = true;

        return $this;
    }

    /**
     * Make current column to UNSIGNED type.
     */
    public function unsigned()
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['unsigned'] = true;

        return $this;
    }

    /**
     * Make current column to NOT NULL type.
     */
    public function notNull()
    {
        $columnKey = $this->__getColumnKey();

        $this->__columnProperties[$columnKey]['notnull'] = true;

        return $this;
    }

    /**
     * Shortcut of status field.
     */
    public function addStatus()
    {
        $this->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng (Bật | Tắt)');
        return $this;
    }

    /**
     * Shortcut of created_at field.
     */
    public function addCreatedAt()
    {
        $this->addColumn('created_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo');

        return $this;
    }

    /**
     * Shortcut of updated_at field.
     */
    public function addUpdatedAt()
    {
        $this->addColumn('updated_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật');

        return $this;
    }

    /**
     * Add a column to current pointed table.
     * @param  string $field - Field name of column.
     */
    public function addColumn($field = "")
    {
        if (empty($field)) {
            throw new Exception(__METHOD__." - Column name cannot be null");
        }

        $tableKey = $this->__getTableKey();

        if (empty($tableKey)) {
            throw new Exception(__METHOD__." - Table must be declare before adding column");
        }

        $fieldName = $tableKey . "_" . $field;

        $this->__columns[$tableKey][] = $fieldName;

        if (count($this->__columns[$tableKey]) > 1) {
            next($this->__columns[$tableKey]);
        }

        // Make sure modifying is off
        $this->__isModifying = false;
        $this->__isRenaming = false;

        return $this;
    }

    /**
     * Set a primary key to current pointed table.
     * @param  string $primaryField - Primary field name.
     */
    public function setPrimaryKey($primaryField = "")
    {
        if (empty($primaryField)) {
            throw new Exception(__METHOD__." - Primary field name cannot be null");
        }

        $tableKey                     = $this->__getTableKey();
        $primaryFieldName             = $tableKey . "_" . $primaryField;
        $this->__primaries[$tableKey] = $primaryFieldName;

        $this->addColumn($primaryField);
        $this->addIndex($primaryField, $primaryField . "_UNIQUE")->unique();

        return $this;
    }

    /**
     * Get key of current column pointer.
     * @return string - Column key
     */
    private function __getColumnKey()
    {
        $tableKey = $this->__getTableKey();
        if (empty($tableKey) || empty($this->__columns[$tableKey])) {
            return;
        }

        // If this is in modifying process return the column that are modifying
        if($this->__isModifying) {
            return current(current($this->__modifyColumns)[$tableKey]);
        }

        // If this is in renaming process return the column that are renaming
        if($this->__isRenaming) {
            return current(current($this->__renameColumns)[$tableKey]);
        }

        return current($this->__columns[$tableKey]);
    }

    /**
     * Get key of current table pointer.
     * @return string - Table key.
     */
    private function __getTableKey()
    {
        $versionKey = $this->__getVersionKey();
        if (empty($versionKey) || empty($this->__tables[$versionKey])) {
            return;
        }

        return current($this->__tables[$versionKey]);
    }

    /**
     * Get version key (major and minor)
     * @return string - Version key
     */
    private function __getVersionKey()
    {
        if (empty($this->__versionMajors) || empty($this->__versionMinors)) {
            return;
        }
        return (string) $this->__getMajorKey() . $this->__getMinorKey();
    }

    /**
     * Adding table to version.
     * @param  string $tableName - Name of table.
     */
    public function addTable($tableName)
    {
        if (empty($tableName)) {
            throw new Exception(__METHOD__." - Table name cannot be null");
        }

        $versionKey = $this->__getVersionKey();

        if (empty($versionKey)) {
            throw new Exception(__METHOD__." - Version must be declared before adding table");
        }

        $this->__tables[$versionKey][] = $tableName;

        if (count($this->__tables[$versionKey]) > 1) {
            next($this->__tables[$versionKey]);
        }

        return $this;
    }

    /**
     * Get major version key
     * @return integer - Version number.
     */
    private function __getMajorKey()
    {
        if (empty($this->__versionMajors)) {
            return;
        }

        return current($this->__versionMajors);
    }

    /**
     * Get minor version key
     * @return integer - Version number
     */
    private function __getMinorKey()
    {
        if (count($this->__versionMinors) < 1) {
            return;
        }

        $majorKey = $this->__getMajorKey();
        return current($this->__versionMinors[$majorKey]);
    }

    /**
     * Creating version branch
     * @param  string $version - Version with format x.x
     */
    public function setVersion($version)
    {
        $verArray = explode(".", $version);
        $major    = intval($verArray[0]);
        $minor    = intval($verArray[1]);
        if (count($verArray) != 2) {
            throw new Exception(__METHOD__." - Version is in invalid format, the format must be used: x.x");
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
    }
}
