<?php
/**
 * Class VSInstallerData
 * This class contains all functions to build schema for VSInstaller.
 * @category Library
 * @package Installer
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2
 * @since VCMS 7.0, Installer 1.0
 */

class VSInstallerData
{
    private static $__instance = null;

    /**
     * PHP PDO object.
     * @var PDO
     */
    private $__pdo = null;

    /**
     * Store all versions of module
     * @var array (index => version number)
     */
    private $__versions = array();

    /**
     * Store list of tables
     * @var array (
     *       version => array(table_name[, table_name])
     * )
     */
    private $__tables = array();

    private $__updates    = array();
    private $__copyTables = array();
    /**
     * Store list of table to drop.
     * @var array
     */
    private $__dropTables = array();
    /**
     * Store list of primary key of tables
     * @var array (
     *      table_name => primary_key
     * )
     */
    private $__primaries = array();

    /**
     * Store list of columns in tables
     * @var array (
     *      table_name => array(index => column_name)
     * )
     */
    private $__columns = array();

    /**
     * Store list of column properties (definitions)
     * @var array (
     *      column_name => array(
     *          'type' => data type (INT, VARCHAR,...),
     *          'limit' => data lenght,
     *          'default' => default value,
     *          'notnull' => boolean,
     *          'unsigned' => boolean,
     *          'comment' => stringstring
     *      )
     * )
     */
    private $__columnProperties = array();

    /**
     * Store list indexs of tables
     * @var array (
     *      table_name => array(
     *          'index' => array (index => array(column_name[, column_name])),
     *          'name' => array (index_name[, index_name])
     *          'type' => array (MySQL index type[, MySQL index type])
     *      )
     * )
     */
    private $__indexs = array();

    private $__fulltextCount = 0;

    private $__dropIndexs = array();
    /**
     * Store list foreign keys of tables
     * @var array (
     *      table_name => array (
     *          'key' => array (key_name[, key_name]),
     *          'table' => array (table_name[, table_name])
     *          'column' => array (column_name[, column_name])
     *          'delete' => array (MySQL ON DELETE type)
     *          'update' => array (MySQL ON UPDATE type),
     *
     *      )
     * )
     */
    private $__foreignKeys = array();

    /**
     * Store list of columns to drop in tables
     * @var array (
     *      version => array (
     *          table_name => array (column_name[, column_name])
     *      )
     * )
     */
    private $__dropForeignKeys = array();

    /**
     * Store list of columns to drop in tables
     * @var array (
     *      version => array (
     *          table_name => array (column_name[, column_name])
     *      )
     * )
     */
    private $__dropColumns = array();

    /**
     * Store list of rename columns in tables
     * @var array (
     *      version => array (
     *          table_name => array (old_name, new_name)
     *      )
     * )
     */
    private $__renameColumns = array();

    /**
     * Flag to idetify that renameing command is on.
     * @var boolean
     */
    private $__isRenaming = false;

    /**
     * Store list of modify columns in tables
     * @var array (
     *      version => array (
     *          table_name => array (column_name => definition)
     *      )
     * )
     */
    private $__modifyColumns = array();

    /**
     * Flag to identify that modifying command is on.
     * @var boolean
     */
    private $__isModifying = false;

    /**
     * Store list of dependent tables from dependent modules
     * @var array (table_name[, table_name])
     */
    private $__dependentTables = array();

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
    private $__queries = array();

    /**
     * List of error messages if there is errors after validation
     * @var array
     */
    private $__errorMsgs = array();

    /**
     * Add dependent data for foreign key checking
     * @param  array $tables
     */
    public function addDependentData($tables = array(), $columns = array())
    {
        if (VSArray::count($tables) < 1) {
            return;
        }

        $this->__dependentTables  = VSArray::merge($tables, $this->__dependentTables);
        $this->__dependentColumns = VSArray::merge($columns, $this->__dependentColumns);
    }

    public function getColumns()
    {
        return $this->__columns;
    }

    public function getTables()
    {
        $tables = array();
        foreach ($this->__tables as $version) {
            $tables = VSArray::merge($version, $tables);
        }
        // Remove duplicate tables
        $tables = VSArray::unique($tables);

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
            $this->__pdo = new PDO('mysql:host=' . $host . '; dbname=' . $database, $username, $password, array(
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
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
            die('ERROR in establish connection: ' . $e->getMessage());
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

    public function setForeignKeyCheck($set = 1)
    {
        $set = intval($set);

        $this->__pdo->exec('SET FOREIGN_KEY_CHECKS = ' . $set);
    }

    public function uninstall()
    {
        // Getting tables
        $tables = $this->getTables();

        // No table? Nothing to do
        if (VSArray::count($tables) < 1) {
            return true;
        }

        // Do not check foreign key constraints
        $this->setForeignKeyCheck(0);

        // First getting reference tables in foreign key
        $refTables = array();
        $keyTables = array();
        foreach ($this->__foreignKeys as $table => $foreignKey) {
            $keyTables[] = $table;
            foreach ($foreignKey['table'] as $refTable) {
                $refTables[] = $refTable;
            }
        }
        $refTables = VSArray::unique($refTables);

        // Start drop tables that have no table reference to them first
        $noRefTables   = array_diff($tables, $refTables);
        $strDropTables = '`' . TABLE_PREFIX . implode('`,`' . TABLE_PREFIX, $noRefTables) . '`';

        try {
            $this->__pdo->query(sprintf($this->__getQuery('drop_table'), $strDropTables));
        } catch (PDOException $e) {
            // Specify to check foreign key constraints (this is the default)
            $this->setForeignKeyCheck(1);
            $this->__errorMsgs[] = $e->getMessage();
            return false;
        }
        // Start drop tables that have tables reference to
        $refKeyTables = array_intersect($keyTables, $refTables);
        $dropResult   = $this->__dropRefTables($refKeyTables);
        if ($dropResult === false) {
            // Specify to check foreign key constraints (this is the default)
            $this->setForeignKeyCheck(1);
            return false;
        }

        $refNoKeyTables = array_diff($refTables, $keyTables);
        $refNoKeyTables = array_intersect($refNoKeyTables, $tables);

        $strDropTables = '`' . TABLE_PREFIX . implode('`,`' . TABLE_PREFIX, $refNoKeyTables) . '`';
        try {
            $this->__pdo->query(sprintf($this->__getQuery('drop_table'), $strDropTables));
        } catch (PDOException $e) {
            // Specify to check foreign key constraints (this is the default)
            $this->setForeignKeyCheck(1);
            $this->__errorMsgs[] = $e->getMessage();
            return false;
        }

        $this->setForeignKeyCheck(1);

        return true;
    }

    private function __dropRefTables($refKeyTables = array())
    {
        if (VSArray::count($this->__foreignKeys) < 1) {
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
        if (!$this->__pdo->inTransaction()) {
            $this->__pdo->beginTransaction();
        }

        foreach ($this->__queries as $query) {
            try {
                $this->__pdo->query($query);
            } catch (PDOException $e) {
                $this->__errorMsgs[] = $e->getMessage();
                $this->__errorMsgs[] = 'SQL query: ' . $query;
                // Rollback transaction
                $this->__pdo->rollBack();
                return false;
            }
        }
        // Commit transaction
        $this->__pdo->commit();
        return true;
    }

    private function __buildMessage($key = '', $text = '')
    {
        if (empty($text) || empty($key)) {
            throw new VSException('Key and text cannot be empty');
        }

        $arguments = array_slice(func_get_args(), 2);

        $msg = '';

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
        $dropColumns = array();

        // No need to do anything if dropColumns is empty
        if (empty($this->__dropColumns)) {
            return array(
                'type' => $result,
                'data' => $dropColumns,
            );
        }

        // Getting drop columns just with version need to upgrade

        $intersectDropColumns = array_intersect_key($this->__dropColumns, $versionKeys);
        foreach ($intersectDropColumns as $version => $tbls) {
            foreach ($tbls as $table => $columns) {
                // Check if the table exists
                if (!in_array($table, $tables)) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_drop_column_no_table', 'Bảng (Table) %s không tồn tại để drop cột (Column) %s', $table, implode(', ', $columns));
                    $result['type']      = false;
                    continue;
                }

                // Check if table there is any columns of table
                if (!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_rename_no_column_defined', 'Cột (Column) %s không được define trong bảng (Table) %s để thực hiện thay đổi tên', implode(', ', $columns), $table);
                    $result              = false;
                    continue;
                }

                $dropColumns[$table] = $columns;
            }
        }

        return array(
            'type' => $result,
            'data' => $dropColumns,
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
    private function __getModifyColumnsFromVersions($tables, $versionKeys)
    {
        $modifyColumns = array();
        $result        = true;

        if (empty($this->__modifyColumns)) {
            return array(
                'type' => $result,
                'data' => $modifyColumns,
            );
        }

        foreach ($versionKeys as $version) {
            if (!isset($this->__modifyColumns[$version])) {
                continue;
            }

            foreach ($this->__modifyColumns[$version] as $table => $columns) {
                // Check if the table exists
                if (!in_array($table, $tables)) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_modify_column_no_table', 'Bảng (Table) %s không tồn tại để chỉnh sửa cột (Column) %s', $table, implode(', ', array_keys($columns)));
                    $result              = false;
                    continue;
                }

                // Check if there is any columns of table
                if (!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_modify_no_column_defined', 'Bảng (Table) %s cần chỉnh sửa không tồn tại cột nào', $table);
                    $result              = false;
                    continue;
                }

                // foreach ($columns as $column => $definition) {
                //     // Check if columns want to drop exists
                //     if (!in_array($column, $this->__columns[$table])) {
                //         $this->__errorMsgs[] = $this->__buildMessage('install_modify_column_not_exists', 'Cột (Column) %s không tồn tại để chỉnh sửa', $column);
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

    private function __getRenameColumnsFromVersions($tables, $versions)
    {
        // Getting rename columns just with version need to upgrade
        $result        = true;
        $renameColumns = array(
            // 'old' => array(),
            // 'new' => array()
        );

        if (empty($this->__renameColumns)) {
            return array(
                'type' => true,
                'data' => $renameColumns,
            );
        }

        // If column to rename is foreign key, add them to this array
        $dropForeignKeys    = array();
        $currentForeignKeys = array();
        foreach ($versions as $version) {
            if (!isset($this->__renameColumns[$version])) {
                continue;
            }

            $renameColumnTables = $this->__renameColumns[$version];

            foreach ($renameColumnTables as $table => $columns) {
                // Check if the table exists
                if (!in_array($table, $tables)) {
                    $this->__errorMsgs[] = $this->__buildMessage(
                        'install_rename_column_no_table',
                        'Bảng [%s] không tồn tại để thay đổi tên cột [%s]',
                        $table, VSString::implode(',', VSArray::keys($columns))
                    );
                    $result = false;
                    continue;
                }

                // Check if table there is any columns of table
                if (!isset($this->__columns[$table])) {
                    $this->__errorMsgs[] = $this->__buildMessage(
                        'install_rename_no_column_defined',
                        'Bảng [%s] không có cột nào được định nghĩa',
                        $table
                    );
                    $result = false;
                    continue;
                }

                foreach ($columns as $oldField => $newField) {
                    if (!isset($this->__foreignKeys[$table])) {
                        continue;
                    }

                    if (in_array($newField, VSArray::keys($this->__foreignKeys[$table]))) {
                        $dropForeignKeys[$table][] = $oldField;
                    }
                }
                if (empty($renameColumns[$table])) {
                    $renameColumns[$table] = array();
                }

                $renameColumns[$table] += $columns;

                $currentForeignKeys = VSArray::merge($currentForeignKeys, $this->__getCurrentForeignKeys($table));
            }
        }

        // Drop foreign keys
        if (!empty($dropForeignKeys)) {
            // Getting current foreign keys
            $dfkStrings = array();
            foreach ($dropForeignKeys as $table => $foreignKeys) {
                $foreignKeyNames = array();
                foreach ($foreignKeys as $foreignKey) {
                    if (!isset($currentForeignKeys[$foreignKey])) {
                        continue;
                    }

                    $foreignKeyNames[] = $currentForeignKeys[$foreignKey];
                }

                if (!empty($foreignKeyNames)) {
                    $dfkString         = VSString::implode(', ', $foreignKeyNames, 'DROP FOREIGN KEY %s');
                    $sqlTable          = $this->__getQuery('alter_table');
                    $this->__queries[] = sprintf($sqlTable, $table, $dfkString);
                }
            }
        }

        return array(
            'type' => $result,
            'data' => $renameColumns,
        );
    }

    /**
     * Validate table schema for upgrading and building query.
     */
    public function validateUpgrade($fromVersion)
    {
        $result = true;
        // $fromVersion = '1.1';
        // Extracting version need to upgrade
        $versions = array();
        foreach ($this->__versions as $version) {
            if ($version->isEarlier($fromVersion)) {
                continue;
            }

            $versions[] = $version->string();
        }

        // No later version
        if (VSArray::count($versions) < 1) {
            return true;
        }

        // Connecting database to get table schema
        $this->__connectDB();

        // Dropping tables, from 1.2
        $dropTables = array();
        foreach ($this->__dropTables as $versionKey => $table) {
            if (!in_array($versionKey, $versions)) {
                continue;
            }

            $dropTables += $table;
        }

        if (!empty($dropTables)) {
            $strDropTables     = VSString::implode(',', $dropTables, '`' . TABLE_PREFIX . '%s`');
            $this->__queries[] = sprintf($this->__getQuery('drop_table'), $strDropTables);
        }

        // Get table need to copy
        $copyTables = array();
        foreach ($this->__copyTables as $versionKey => $tables) {
            if (!in_array($versionKey, $versions)) {
                continue;
            }

            $copyTables = VSArray::merge($copyTables, $tables);
        }

        // Getting tables
        $tables     = array(); // List of tables from current module version
        $oldTables  = array(); // List of old tables
        $fullTables = array(); // List of full tables
        foreach ($this->__tables as $versionKey => $table) {
            if (in_array($versionKey, $versions)) {
                $tables = VSArray::merge($tables, $table);
            } else {
                $oldTables = VSArray::merge($oldTables, $table);
            }

            $fullTables = VSArray::merge($fullTables, $table);
        }
        $tables     = VSArray::unique($tables);
        $oldTables  = VSArray::unique($oldTables);
        $fullTables = VSArray::unique($fullTables);

        // Determine new tables that need to create
        $newTables = array_diff($tables, $oldTables);

        // Build new table queries
        $tblResult = $this->__buildCreateTableQueries($newTables, $copyTables); //, $dropColumns, $renameColumns);
        if ($tblResult === false) {
            $result = $tblResult;
        }

        // Drop foreign keys
        if (!empty($this->__dropForeignKeys)) {
            $dfkStrings = array();
            foreach ($this->__dropForeignKeys as $table => $foreignKeys) {
                $dfkStrings[] = VSString::implode(', ', $this->__dropForeignKeys[$table], 'DROP FOREIGN KEY ' . TABLE_PREFIX . $table . '_ibfk%s');
            }

            $sqlTable          = $this->__getQuery('alter_table');
            $this->__queries[] = sprintf($sqlTable, $table, implode(', ', $columnStrings));
            $strDropTables     = VSString::implode(',', $dropTables, '`' . TABLE_PREFIX . '%s`');
            $this->__queries[] = sprintf($this->__getQuery('drop_table'), $strDropTables);
        }

        // Build queries for table need to alter
        $alterTables = array_diff($tables, $newTables);
        $alterResult = $this->__buildAlterTableQueries($versions, $alterTables, $fullTables);
        if ($alterResult === false) {
            $result = $alterResult;
        }

        if (!empty($this->__dropIndexs)) {
            foreach ($this->__dropIndexs as $versionKey => $tables) {
                if (!in_array($versionKey, $versions)) {
                    continue;
                }

                foreach ($tables as $table => $index) {
                    $this->__queries[] = VSString::implode(', ', $index, 'DROP INDEX %s ON ' . TABLE_PREFIX . $table);
                }
            }
        }

        // Update tables
        foreach ($this->__updates as $versionKey => $tables) {
            if (!in_array($versionKey, $versions)) {
                continue;
            }

            $sqlUpdate = $this->__getQuery('update_table');
            foreach ($tables as $table => $updates) {
                foreach ($updates as $fields) {
                    $setStrings = array();
                    foreach ($fields['set'] as $field => $value) {
                        $setStrings[] = $field . '=' . $value;
                    }

                    $whereStrings = array();
                    foreach ($fields['where'] as $field => $value) {
                        $whereStrings[] = $field . '=' . $value;
                    }

                    $updateQuery = sprintf(
                        $sqlUpdate, $table, VSString::implode(',', $setStrings)
                    );

                    if (!empty($whereStrings)) {
                        $updateQuery .= ' WHERE ' . VSString::implode(' AND ', $whereStrings);
                    }

                    $this->__queries[] = $updateQuery;
                }
            }
        }

        return $result;
    }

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

    /**
     * Get current foreign key in schema.
     * @param  string $table - Current table name.
     * @return array        - List of current foreign key.
     */
    private function __getCurrentForeignKeys($table)
    {
        $result = $this->__pdo->query(sprintf($this->__getQuery('get_key'), $table));

        $keys = array();
        foreach ($result as $index) {
            $keys[$index['COLUMN_NAME']] = $index['CONSTRAINT_NAME'];
        }

        return $keys;
    }

    private function __buildAlterTableQueries($versionKeys, $tables, $fullTables)
    {
        $result = true;

        // Get drop columns
        $dropResult = $this->__getDropColumnsFromVersions($fullTables, $versionKeys);
        if ($dropResult['type'] === false) {
            $result = $dropResult['type'];
        }
        $dropColumns = $dropResult['data'];
        // Get rename columns
        $renameResult = $this->__getRenameColumnsFromVersions($fullTables, $versionKeys);
        if ($renameResult['type'] === false) {
            $result = $renameResult['type'];
        }
        $renameColumns = $renameResult['data'];

        // Get modify columns
        $modifyResult = $this->__getModifyColumnsFromVersions($fullTables, $versionKeys);
        if ($modifyResult['type'] === false) {
            $result = $modifyResult['type'];
        }
        $modifyColumns = $modifyResult['data'];

        foreach ($tables as $table) {
            // Getting current columns
            $currentColumns = $this->__getCurrentColumns($table);
            // Getting new columns
            $newColumns = array_diff($this->__columns[$table], $currentColumns);
            // Start alter table
            $columnStrings = array();
            foreach ($newColumns as $column) {
                // Ignore if this column will be reanem on later versions
                if (isset($renameColumns[$table])) {
                    if (in_array($column, $renameColumns[$table])) {
                        continue;
                    }

                }

                if (empty($this->__columnProperties[$column]['type'])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_column_no_type', 'Cột %s thuộc bảng %s chưa xác định kiểu dữ liệu', $column, $table);
                    $result              = false;
                    continue;
                }

                // Build add column query
                $sqlCol = $this->__buildAddColumn($column, $table);

                if (!empty($sqlCol)) {
                    $columnStrings[] = 'ADD COLUMN ' . $sqlCol;
                    if (in_array($column, $this->__primaries)) {
                        $columnStrings[] = 'ADD PRIMARY KEY(`' . $column . '`)';
                    }
                }
            }

            // Build drop columns queries
            if (isset($dropColumns[$table])) {
                foreach ($dropColumns[$table] as $column) {
                    $columnStrings[] = 'DROP COLUMN ' . $column;
                }
            }

            // Build rename columns queries
            if (isset($renameColumns[$table])) {
                foreach ($renameColumns[$table] as $oldName => $newName) {
                    $columnStrings[] = 'CHANGE ' . $oldName . ' ' . $newName . ' ' . $this->__getColumnDefinition($newName, $table);
                }
            }

            if (isset($modifyColumns[$table])) {
                foreach ($modifyColumns[$table] as $column) {
                    $columnStrings[] = 'MODIFY ' . $column . ' ' . $this->__getColumnDefinition($column, $table);
                }
            }

            if (isset($this->__indexs[$table])) {
                // Getting current columns
                $resultIndex = $this->__getCurrentIndex($table);
                // Getting new columns
                $newIndex = array_diff($this->__indexs[$table]['name'], $resultIndex);
                // Adding index
                foreach ($newIndex as $indexKey => $index) {
                    // Ignore if column will be rename
                    if (isset($renameColumns[$table])
                        && in_array($table . '_' . $index, $renameColumns[$table])) {
                        continue;
                    }

                    $iColumns = $this->__indexs[$table]['index'][$indexKey];

                    $sqlIndex = $this->__buildAddIndex($table, $indexKey, $iColumns);
                    if ($sqlIndex === false) {
                        $result = false;
                        continue;
                    }

                    $columnStrings[] = 'ADD ' . $sqlIndex;
                }
            }
            // Adding foreign keys
            if (isset($this->__foreignKeys[$table])) {
                // Getting current foreign keys
                $resultKeys = $this->__getCurrentForeignKeys($table);
                // Getting new foreign key
                foreach ($this->__foreignKeys[$table] as $foreignKey => $keyName) {
                    if (!isset($resultKeys[$foreignKey])) {
                        continue;
                    }

                    unset($this->__foreignKeys[$table][$foreignKey]);
                }

                if (!empty($this->__foreignKeys[$table])) {
                    $fkResult = $this->__buildForeignKey($table);
                    if ($fkResult !== false) {
                        $fkStrings     = 'ADD ' . implode(', ADD ', $fkResult);
                        $columnStrings = VSArray::merge($columnStrings, explode(',', $fkStrings));
                    } else {
                        $result = $fkResult;
                    }
                }
            }

            if (!empty($columnStrings)) {
                $sqlTable = $this->__getQuery('alter_table');

                if ($this->__fulltextCount > 1) {
                    $fulltextCount = 0;

                    foreach ($columnStrings as $key => $columnString) {
                        if ($fulltextCount == $this->__fulltextCount) {
                            break;
                        }

                        if (VSString::has($columnString, 'ADD FULLTEXT')) {
                            $fulltextCount++;

                            if ($fulltextCount > 1) {
                                $this->__queries[] = sprintf($sqlTable, $table, $columnString);
                                unset($columnStrings[$key]);
                            }
                        }
                    }
                }

                $this->__queries[] = sprintf($sqlTable, $table, implode(', ', $columnStrings));
            }
        }

        $this->__disconnectDB();

        return $result;
    }

    /**
     * Get list of table relationship from self::$__foreignKeys.
     * @return array
     */
    private function __getTableRelationship()
    {
        $relationship = array();
        foreach ($this->__foreignKeys as $table => $constraints) {
            foreach ($constraints as $constraint) {
                $relationship[$table][] = $constraint['table'];
            }
        }

        return $relationship;
    }

    /**
     * Sort list of table by checking foreign key constraint.
     * @param  array  $tables
     * @param  array  $tableRelationships
     * @return array
     */
    public function __sortTablesByForeignKeys($tables = array(), $tableRelationships = array())
    {
        $tables       = VSArray::combine($tables, $tables);
        $sortedTables = array();
        foreach ($tableRelationships as $table => $dependencies) {
            foreach ($dependencies as $dependency) {
                // If dependency is not in list of table, mean it's belong to another module
                // No need to listed it in sorted tables
                if (!isset($tables[$dependency])) {
                    continue;
                }

                // Otherwise, if it isn't in listed, add to list of sorted tables at the beggining
                if (!isset($sortedTables[$dependency])) {
                    array_unshift($sortedTables, $dependency);
                    continue;
                }
            }

            $sortedTables[$table] = $table;
        }
        // Merge array to make sure table have not been listed will be filled
        $sortedTables = VSArray::merge($sortedTables, $tables);
        $sortedTables = VSArray::unique($sortedTables);

        return $sortedTables;
    }

    /**
     * Validate table schema for installation and building query.
     */
    public function validateInstall()
    {
        $result = true;

        // No schema for any version? No need to do anything
        if (VSArray::count($this->__versions) < 1) {
            return true;
        }

        // Getting tables
        $tables = array();
        foreach ($this->__tables as $version) {
            $tables = VSArray::merge($tables, $version);
        }
        $tables = VSArray::unique($tables);

        // There is no tables? No need to do anything
        if (VSArray::count($tables) < 1) {
            return true;
        }

        $tableRelationships = $this->__getTableRelationship();
        // Foreign key check and sorting table list
        $sortedTables = $this->__sortTablesByForeignKeys($tables, $tableRelationships);
        // Remove tables not in installing module
        foreach ($sortedTables as $key => $table) {
            if (!in_array($table, $tables)) {
                unset($sortedTables[$key]);
            }

        }

        // Build table queries
        $tblResult = $this->__buildCreateTableQueries($sortedTables);
        if ($tblResult === false) {
            $result = $tblResult;
        }

        return $result;
    }

    /**
     * Build CREATE TABLE queries
     * @param  array $tables     - List of tables to create
     * @param  array  $copyTables - List of tables for copying data.
     * @return array - Result
     */
    private function __buildCreateTableQueries($tables, $copyTables = array())
    {
        $result = true;

        foreach ($tables as $table) {

            $columnStrings = array();
            $columns       = array();
            foreach ($this->__columns[$table] as $column) {
                if (empty($this->__columnProperties[$column]['type'])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_column_no_type', 'Cột %s thuộc bảng %s chưa xác định kiểu dữ liệu', $column, $table);
                    $result              = false;
                    continue;
                }

                // Build add column query
                $sqlCol = $this->__buildAddColumn($column, $table);

                if (!empty($sqlCol)) {
                    $columnStrings[] = $sqlCol;
                    $columns[]       = VSString::replace($column, $table . '_');
                }

            }

            // Adding primary key
            if (isset($this->__primaries[$table])) {
                $columnStrings[] = 'PRIMARY KEY (`' . $this->__primaries[$table] . '`)';
            }
            // Adding index
            if (isset($this->__indexs[$table])) {
                foreach ($this->__indexs[$table]['index'] as $indexKey => $iColumns) {
                    $sqlIndex = $this->__buildAddIndex($table, $indexKey, $iColumns);
                    if ($sqlIndex === false) {
                        $result = false;
                        continue;
                    }

                    $columnStrings[] = $sqlIndex;
                }
            }

            // Adding foreign keys
            if (isset($this->__foreignKeys[$table])) {
                $fkResult = $this->__buildForeignKey($table);
                if ($fkResult !== false) {
                    $columnStrings = VSArray::merge($columnStrings, $fkResult);
                } else {
                    $result = $fkResult;
                }

            }

            $sqlTable          = $this->__getQuery('create_table');
            $this->__queries[] = sprintf($sqlTable, $table, implode(', ', $columnStrings));

            if (isset($copyTables[$table])) {
                $source            = $copyTables[$table]['source'];
                $ignoreColumns     = $copyTables[$table]['ignore_columns'];
                $columns           = array_diff($columns, $ignoreColumns);
                $sqlCopyTable      = $this->__getQuery('copy_table');
                $this->__queries[] = sprintf(
                    $sqlCopyTable, $table, VSString::implode(',', $columns, $table . '_%s'),
                    VSString::implode(',', $columns, $source . '_%s'), $source
                );
            }
        }

        return $result;
    }

    private function __buildForeignKey($table)
    {
        $refTables = array();
        $fkStrings = array();
        $result    = true;

        foreach ($this->__foreignKeys[$table] as $foreignKey => $constraint) {
            // Check if there are two foreign keys point to same table
            $refTable    = $this->__foreignKeys[$table][$foreignKey]['table'];
            $refTables[] = $refTable;

            // Check if column in current module exist to make it as foreign key
            if (!in_array($foreignKey, $this->__columns[$table])) {
                $this->__errorMsgs[] = $this->__buildMessage('install_foreign_keys_not_exist', 'Cột (Column) %s không tồn tại để thiết lập Khoá ngoại (Foreign Key)', $foreignKey);
                $result              = false;
                continue;
            }

            $dependentExist = false;
            if (in_array($refTable, $this->__dependentTables)) {
                $dependentExist = true;
            }

            // Check if reference table exist in columns array
            $refCol = $this->__foreignKeys[$table][$foreignKey]['column'];
            if (!isset($this->__columns[$refTable])) {
                // If not checking in dependencies
                if ($dependentExist === false) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_ref_table_not_exist', 'Bảng tham chiếu (Reference Table) %s không tồn tại', $refTable);
                    $result              = false;
                    continue;
                }
                // If dependencies table exist, check if it has reference column
                if (!in_array($refCol, $this->__dependentColumns[$refTable])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_reference_keys_not_exist', 'Khoá ngoại (Foreign Key) %s không tồn tại', $refCol);
                    $result              = false;
                    continue;
                }
            }
            // reference table exist in column array but not ref column does not exist
            elseif (!in_array($refCol, $this->__columns[$refTable])) {
                // Check it in dependent columns
                if (!in_array($refCol, $this->__dependentColumns[$refTable])) {
                    $this->__errorMsgs[] = $this->__buildMessage('install_reference_keys_not_exist', 'Khoá ngoại (Foreign Key) %s không tồn tại', $refCol);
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
                $this->__erorrMsgs[] = $this->__buildMessage('install_keys_not_match', 'Dữ liệu của %s, %s không đồng bộ để thiết lập foreign key', $foreignKey, $refCol);
                $result              = false;
                continue;
            }

            $sqlForeignKey = $this->__getForeignKeySQLString($table, $foreignKey);

            $fkStrings[] = $sqlForeignKey;
        }

        if ($result === false) {
            return $result;
        }

        return $fkStrings;
    }

    /**
     * Get SQL string for foreign key.
     * @param  string $table
     * @param  string $key
     * @return string
     */
    private function __getForeignKeySQLString($table, $key)
    {
        // Foreign Key name
        $symbol = 'ibfk_' . $key;
        // Column as foreign keys
        $foreignKey = '`' . $key . '`';
        // Reference table
        $referenceTable = $this->__foreignKeys[$table][$key]['table'];
        // Reference columns
        $referenceColumn = '`' . $this->__foreignKeys[$table][$key]['column'] . '`';
        // On delete
        $onDelete = $this->__foreignKeys[$table][$key]['delete'];
        // On update
        $onUpdate      = $this->__foreignKeys[$table][$key]['update'];
        $sqlForeignKey = sprintf(
            $this->__getQuery('add_foreign_key'),
            $symbol, $foreignKey, $referenceTable, $referenceColumn, $onDelete, $onUpdate
        );

        return $sqlForeignKey;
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
        $sqlIndex = '';

        // Check if column exist
        $intersectColumns = array_intersect($indexColumns, $this->__columns[$table]);
        if (VSArray::count($intersectColumns) != VSArray::count($indexColumns)) {
            $indexColumn         = current(array_diff($indexColumns, $intersectColumns));
            $this->__errorMsgs[] = $this->__buildMessage('install_column_index_not_exist', 'Cột %s thuộc bảng %s không tồn tại để thiết lập chỉ mục (index)', $indexColumn, $table);
            return false;
        }

        if (isset($this->__indexs[$table]['type'][$indexKey])) {
            if ($this->__indexs[$table]['type'][$indexKey] == 'FULLTEXT') {
                // Checking if column is valid for fulltext index
                $validFullText = false;
                $indexColumn   = '';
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
                    $this->__errorMsgs[] = $this->__buildMessage('install_column_index_invalid_fulltext', 'Cột %s không thể được lập chỉ mục với định dạng FULLTEXT', $indexColumn);
                    return false;
                }
                $sqlIndex .= 'FULLTEXT';
                $this->__fulltextCount++;
            } else {
                $sqlIndex .= 'UNIQUE';
            }

        }

        $indexCol = '`' . implode('` ASC, `', $indexColumns) . '` ASC';
        $sqlIndex .= ' INDEX `' . $this->__indexs[$table]['name'][$indexKey] . '` (' . $indexCol . ')';

        return $sqlIndex;
    }

    private function __getColumnDefinition($column = '', $table = '')
    {
        if (empty($column)) {
            return '';
        }

        $colDefinition = $this->__columnProperties[$column]['type'];

        // Check if this column is string type
        $stringType = false;
        if (strpos($this->__columnProperties[$column]['type'], 'CHAR') !== false
            || strpos($this->__columnProperties[$column]['type'], 'TEXT') !== false) {
            $stringType = true;
        }

        // Limit string
        if (!empty($this->__columnProperties[$column]['limit'])) {
            $colDefinition .= '(' . $this->__columnProperties[$column]['limit'] . ')';
        }
        // Unsign string
        if (!empty($this->__columnProperties[$column]['unsigned'])) {
            // String type cannot be unsigned
            if ($stringType === true) {
                $this->__errorMsgs[] = $this->__buildMessage('install_column_type_unsigned_invalid', 'Cột (Column) %s với kiểu dữ liệu TEXT, CHAR, VARCHAR không phù hợp với thuộc tính UNSIGNED', $column);
                return false;
            } else {
                $colDefinition .= ' UNSIGNED';
            }
        }
        // Not null string
        if (!empty($this->__columnProperties[$column]['notnull'])) {
            $colDefinition .= ' NOT NULL';
        }
        // Primary must be not null and auto increment
        elseif (isset($this->__primaries[$table])) {
            if ($this->__primaries[$table] == $column) {
                $colDefinition .= ' NOT NULL AUTO_INCREMENT';
            }
        }
        // Default value string
        if (isset($this->__columnProperties[$column]['default'])) {
            // Text type cannot have default value
            if (strpos($this->__columnProperties[$column]['type'], 'TEXT') !== false) {
                $this->__errorMsgs[] = $this->__buildMessage('install_column_default_invalid', 'Cột %s với kiểu BLOB/TEXT không phù hợp với thuộc tính DEFAULT', $column);
                return false;
            }

            $colDefinition .= ' DEFAULT ';
            if ($stringType) {
                $colDefinition .= '\'' . $this->__columnProperties[$column]['default'] . '\'';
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
            $colDefinition .= ' COMMENT \'' . $this->__columnProperties[$column]['comment'] . '\'';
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

        $sqlCol = '`' . $column . '`';
        $sqlCol .= ' ' . $this->__getColumnDefinition($column, $table);

        return $sqlCol;
    }

    private function __getQuery($queryType = '')
    {
        if (empty($queryType)) {
            return;
        }

        $sqlArray = array(
            'create_table'    => 'CREATE TABLE IF NOT EXISTS `' . TABLE_PREFIX . '%s` (%s) COLLATE=\'utf8_general_ci\' ENGINE=InnoDB AUTO_INCREMENT=1',
            'copy_table'      => 'INSERT INTO `' . TABLE_PREFIX . '%s` (%s) SELECT %s FROM `' . TABLE_PREFIX . '%s`',
            'update_table'    => 'UPDATE `' . TABLE_PREFIX . '%s` SET %s',
            'alter_table'     => 'ALTER TABLE `' . TABLE_PREFIX . '%s` %s',
            'drop_table'      => 'DROP TABLE IF EXISTS %s',
            'add_foreign_key' => 'CONSTRAINT `%s` FOREIGN KEY (%s) REFERENCES `' . TABLE_PREFIX . '%s` (%s) ON DELETE %s ON UPDATE %s',
            'get_columns'     => 'DESC ' . TABLE_PREFIX . '%s',
            'get_index'       => 'SHOW INDEX FROM `' . TABLE_PREFIX . '%s`',
            'get_key'         => 'SELECT * FROM information_schema.KEY_COLUMN_USAGE WHERE table_schema = \'' . VSConfig::getDatabase('database', 'backend') . '\' AND table_name=\'' . TABLE_PREFIX . '%s\' AND referenced_table_name IS NOT NULL',
        );

        return $sqlArray[$queryType];
    }

    public function modifyColumn($column = '')
    {
        if (empty($column)) {
            throw new VSException(__METHOD__ . ' - Column name cannot be empty');
        }

        $versionKey = $this->__getVersionKey();
        $tableKey   = $this->__getTableKey();

        $fieldName = $tableKey . '_' . $column;

        if (isset($this->__primaries[$tableKey])) {
            if ($this->__primaries[$tableKey] == $fieldName) {
                throw new VSException(__METHOD__ . ' - Could not modify primary key');
            }
        }

        $key = array_search($fieldName, $this->__columns[$tableKey]);
        // Do nothing if column does not exist
        if ($key === false) {
            return $this;
        }

        $this->__modifyColumns[$versionKey][$tableKey][] = $fieldName;
        unset($this->__columnProperties[$fieldName]);

        // Make sure modifying is on
        $this->__isModifying = true;
        $this->__isRenaming  = false;

        return $this;
    }

    /**
     * Rename column of a table.
     * @param  string $old   - Old or current field name want to rename.
     * @param  string $new   - New field name.
     */
    public function renameColumn($old = '', $new = '')
    {
        if (empty($old) || empty($new)) {
            throw new VSException(__METHOD__ . ' - Old and new column name cannot be empty');
        }

        $versionKey = $this->__getVersionKey();
        $tableKey   = $this->__getTableKey();
        $oldName    = $tableKey . '_' . $old;
        $newName    = $tableKey . '_' . $new;

        if (isset($this->__primaries[$tableKey])) {
            if ($this->__primaries[$tableKey] == $oldName) {
                throw new VSException(__METHOD__ . ' - Could not rename primary key');
            }
        }

        $key = array_search($oldName, $this->__columns[$tableKey]);
        // Do nothing if column does not exist
        if ($key === false) {
            return $this;
        }

        $this->__renameColumns[$versionKey][$tableKey][$oldName] = $newName;

        // Change if field name is in column array
        $this->__columns[$tableKey][$key] = $newName;
        // Change in column properties
        if (isset($this->__columnProperties[$oldName])) {
            $this->__columnProperties[$newName] = $this->__columnProperties[$oldName];
            unset($this->__columnProperties[$oldName]);
        }

        // Change in index
        if (isset($this->__indexs[$tableKey])) {
            foreach ($this->__indexs[$tableKey]['index'] as $key => $value) {
                if (in_array($oldName, $value)) {
                    // Index of one column
                    if (VSArray::count($value) < 2) {
                        $this->__indexs[$tableKey]['index'][$key] = array($newName);
                        $this->__indexs[$tableKey]['name'][$key]  = $new;
                    } else {
                        $k = array_search($oldName, $this->__indexs[$tableKey]['index'][$key]);
                        if ($k !== false) {
                            $this->__indexs[$tableKey]['index'][$key][$k] = $newName;
                        }

                    }
                }
            }
        }

        // Change column name of this table that reference to other table
        if (isset($this->__foreignKeys[$tableKey])
            && isset($this->__foreignKeys[$tableKey][$oldName])) {
            $oldForeignKey = $this->__foreignKeys[$tableKey][$oldName];
            unset($this->__foreignKeys[$tableKey][$oldName]);

            $this->__foreignKeys[$tableKey][$newName] = $oldForeignKey;
        }

        // Change reference columns of foreign key from other tables
        foreach ($this->__foreignKeys as $table => $constraints) {
            if ($table == $tableKey) {
                continue;
            }

            foreach ($constraints as $foreignKey => $constraint) {
                if ($constraint['column'] == $oldName) {
                    $this->__foreignKeys[$table][$foreignKey]['column'] = $newName;
                }
            }
        }

        $this->__isRenaming  = true;
        $this->__isModifying = false;

        return $this;
    }

    /**
     * Drop column of a table.
     * @param  string $field - Column name or field want to drop.
     * @return VSInstallerData - This object.
     */
    public function dropColumn($field = '')
    {
        if (empty($field)) {
            throw new VSException(__METHOD__ . ' - Column name cannot be empty');
        }

        $versionKey = $this->__getVersionKey();
        $tableKey   = $this->__getTableKey();

        $fieldName = $tableKey . '_' . $field;

        $key = array_search($fieldName, $this->__columns[$tableKey]);
        // No need to do other process if column want to drop does not exist
        if ($key === false) {
            return $this;
        }

        $this->__dropColumns[$versionKey][$tableKey][] = $fieldName;

        // Unset if field name is in primary
        if (in_array($fieldName, $this->__primaries)) {
            unset($this->__primaries[$tableKey]);
        }

        // Unset if field name is in column array
        unset($this->__columns[$tableKey][$key]);
        // Unset in column properties
        if (isset($this->__columnProperties[$fieldName])) {
            unset($this->__columnProperties[$fieldName]);
        }

        // Unset in index
        foreach ($this->__indexs[$tableKey]['index'] as $key => $value) {
            if (in_array($fieldName, $value)) {
                if (VSArray::count($value) < 2) {
                    unset($this->__indexs[$tableKey]['index'][$key]);
                    unset($this->__indexs[$tableKey]['name'][$key]);
                    unset($this->__indexs[$tableKey]['type'][$key]);
                } else {
                    $k = array_search($fieldName, $this->__indexs[$tableKey]['index'][$key]);
                    if ($k !== false) {
                        unset($this->__indexs[$tableKey]['index'][$key][$k]);
                    }

                }
            }
        }

        // Also remove foreign keys
        $this->__removeForeignKey($tableKey, $fieldName);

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

        $this->__foreignKeys[$tableKey][$foreignKey][$action] = $type;
        return $this;
    }

    public function fkUpdate($type = 'CASCADE')
    {
        $this->__fkAction($type, 'update');
        return $this;
    }

    public function fkDelete($type = 'CASCADE')
    {
        $this->__fkAction($type, 'delete');
        return $this;
    }

    private function __getKeyOfForeignKey()
    {
        $tableKey = $this->__getTableKey();
        return key($this->__foreignKeys[$tableKey]);
    }

    public function addForeignKey($column = '', $refColumn = '', $refTable = '')
    {
        $tableKey = $this->__getTableKey();

        $setForeignKey = $tableKey . '_' . $column;

        $this->__foreignKeys[$tableKey][$setForeignKey]['table']  = $refTable;
        $this->__foreignKeys[$tableKey][$setForeignKey]['column'] = $refTable . '_' . $refColumn;
        if (VSArray::count($this->__foreignKeys[$tableKey]) > 1
            && key($this->__foreignKeys[$tableKey]) !== $setForeignKey) {
            next($this->__foreignKeys[$tableKey]);
        }

        return $this;
    }

    /**
     * Remove foreign key in self::$__foreignKeys
     * @param  string $table - Table name.
     * @param  string $key   - Column of table that added in foreign keys.
     */
    private function __removeForeignKey($table, $key)
    {
        unset($this->__foreignKeys[$table][$key]);
    }

    /**
     * Drop column of a table.
     * @param  string $field - Column name or field want to drop.
     * @return VSInstallerData - This object.
     */
    public function dropForeignKey($field = '')
    {
        if (empty($field)) {
            throw new VSException(__METHOD__ . ' - Column name cannot be empty');
        }

        $versionKey = $this->__getVersionKey();
        $tableKey   = $this->__getTableKey();

        $fieldName = $tableKey . '_' . $field;

        // No need to do other process if column want to drop does not exist
        if (!isset($this->__foreignKeys[$tableKey][$fieldName])) {
            return $this;
        }

        $this->__dropForeignKeys[$tableKey][] = $fieldName;

        // Unset if constraint is in foreign key arrays
        $this->__removeForeignKey($tableKey, $fieldName);

        return $this;
    }

    public function dropIndex($index = '', $name = '')
    {
        // Identify index name
        if (empty($name)) {
            if (is_array($index)) {
                $indexName = implode('_', $index);
            } else {
                $indexName = $index;
            }

        } else {
            $indexName = $name;
        }

        $indexName = $indexName;
        $tableKey  = $this->__getTableKey();
        if (!in_array($indexName, $this->__indexs[$tableKey]['name'])) {
            return $this;
        }

        $key = array_search($indexName, $this->__indexs[$tableKey]['name']);
        unset($this->__indexs[$tableKey]['index'][$key]);
        unset($this->__indexs[$tableKey]['name'][$key]);
        unset($this->__indexs[$tableKey]['type'][$key]);

        $version = $this->__getVersionKey();

        if (empty($version)) {
            throw new VSException(__METHOD__ . ' - Version must be declared before dropping table');
        }

        $this->__dropIndexs[$version][$tableKey][] = $indexName;

        if (VSArray::count($this->__dropTables[$version]) > 1) {
            next($this->__dropIndexs[$version]);
        }

        return $this;
    }

    /**
     * Add index to current table.
     * @param  mixed $index - String or array of field name to index.
     * @param  mixed $name  - String or array of field name for index name.
     */
    public function addIndex($index = '', $name = '')
    {
        $tableKey = $this->__getTableKey();

        $setIndex = null;
        if (is_array($index)) {
            $indexString = $tableKey . '_' . implode(',' . $tableKey . '_', $index);
            $setIndex    = explode(',', $indexString);
        } else {
            $setIndex = array($tableKey . '_' . $index);
        }

        $this->__indexs[$tableKey]['index'][] = $setIndex;
        if (VSArray::count($this->__indexs[$tableKey]['index']) > 1) {
            next($this->__indexs[$tableKey]['index']);
        }

        if (empty($name)) {
            if (is_array($index)) {
                $indexName = implode('_', $index);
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
    public function onUpdate($value = '')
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
     * Shortcut to set DECIMAL date type.
     * @param  string $limit - Data type lenght.
     */
    public function setDecimal($limit = '20,5')
    {
        $this->setType($limit, 'DECIMAL');
        return $this;
    }

    /**
     * Shortcut to set DOUBLE data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setDouble($limit = '9,6')
    {
        $this->setType($limit, 'DOUBLE');
        return $this;
    }

    /**
     * Shortcut to set FLOAT data type.
     * @param  integer $limit - Data type lenght.
     */
    public function setFloat($limit = '9,6')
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
    public function defaultValue($value = '')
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
    public function setType($limit = 4, $type = 'INT')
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
    public function addComment($comment = '')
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
     * Shortcut to add abstract multi - multi schema relationship.
     */
    public function addAbstractRelationship()
    {
        return $this->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
            ->addColumn('object_id')->setInt(11)->unsigned()->addComment('Id đối tượng');
    }

    /**
     * Shortcut to add location fields include: Title, description, phone, email, address.
     */
    public function addLocation()
    {
        return $this->addTitle()->addDescription()->addPhone()->addEmail()->addAddress();
    }

    /**
     * Shortcut to add description field.
     * @param  string  $comment - Field comment.
     * @param  integer $length  - Default varchar(255).
     */
    public function addDescription($comment = '', $length = 255)
    {
        if (empty($comment)) {
            $comment = 'Mô tả';
        }

        return $this->addColumn('description')->setVarchar($length)->addComment($comment);
    }

    /**
     * Shortcut to add name field.
     * @param  string  $comment - Comment of field.
     * @param  integer $length  - Default varchar(64).
     */
    public function addTitle($comment = '', $length = 64)
    {
        if (empty($comment)) {
            $comment = 'Tiêu đề';
        }

        return $this->addColumn('title')->setVarchar($length)->addComment($comment);
    }

    /**
     * Shortcut to add name field.
     * @param  string  $comment - Comment of field.
     * @param  integer $length  - Default varchar(64).
     */
    public function addName($comment = '', $length = 64)
    {
        if (empty($comment)) {
            $comment = 'Tên';
        }

        return $this->addColumn('name')->setVarchar($length)->addComment($comment);
    }

    /**
     * Shortcut to add address.
     */
    public function addAddress($comment = '')
    {
        if (empty($comment)) {
            $comment = 'Địa chỉ';
        }

        return $this->addColumn('address')->setVarchar(128)->addComment($comment);
    }

    /**
     * Shortcut to add phone.
     */
    public function addPhone()
    {
        return $this->addColumn('phone')->setVarchar(20)->addComment('Điện thoại');
    }

    /**
     * Shortcut to add email.
     * @param  string $comment - Comment for field.
     */
    public function addEmail($comment = '')
    {
        if (empty($comment)) {
            $comment = 'Email';
        }

        return $this->addColumn('email')->setVarchar(128)->addComment($comment);
    }

    /**
     * Shortcut of slug.
     */
    public function addSlug()
    {
        $this->addColumn('slug')->setVarchar(128)->addComment('Slug đối tượng');
        return $this;
    }

    /**
     * Shortcut of status field.
     */
    public function addStatus($defaultValue = 1)
    {
        return $this->addColumn('status')
            ->setTinyInt(1)->notNull()->defaultValue($defaultValue)->addComment('Tình trạng (Bật | Tắt)');
    }

    public function addOrder($defaultValue = 0)
    {
        return $this->addColumn('order')->setInt(11)->unsigned()->defaultValue($defaultValue)->addComment('Thứ tự');
    }

    /**
     * Shortcut of created_at field.
     */
    public function addCreatedAt()
    {
        return $this->addColumn('created_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo');
    }

    /**
     * Shortcut of updated_at field.
     */
    public function addUpdatedAt()
    {
        return $this->addColumn('updated_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật');
    }

    /**
     * Shortcut to add is_deleted field.
     */
    public function addIsDeleted($defaultValue = 0)
    {
        return $this->addColumn('is_deleted')
            ->setTinyInt(1)->unsigned()->notNull()->defaultValue($defaultValue)->addComment('Trạng thái xoá/thùng rác')
            ->addIndex('is_deleted');
    }

    /**
     * Add a column to current pointed table.
     * @param  string $field - Field name of column.
     */
    public function addColumn($field = '')
    {
        if (empty($field)) {
            throw new Exception(__METHOD__ . ' - Column name cannot be null');
        }

        $tableKey = $this->__getTableKey();

        if (empty($tableKey)) {
            throw new VSException(__METHOD__ . ' - Table must be declare before adding column');
        }

        $fieldName = $tableKey . '_' . $field;

        $this->__columns[$tableKey][] = $fieldName;

        if (VSArray::count($this->__columns[$tableKey]) > 1) {
            next($this->__columns[$tableKey]);
        }

        // Make sure modifying is off
        $this->__isModifying = false;
        $this->__isRenaming  = false;

        return $this;
    }

    /**
     * Set a primary key to current pointed table.
     * @param  string $primaryField - Primary field name.
     */
    public function setPrimaryKey($primaryField = '')
    {
        if (empty($primaryField)) {
            throw new Exception(__METHOD__ . ' - Primary field name cannot be null');
        }

        $tableKey                     = $this->__getTableKey();
        $primaryFieldName             = $tableKey . '_' . $primaryField;
        $this->__primaries[$tableKey] = $primaryFieldName;

        $this->addColumn($primaryField);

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
        if ($this->__isModifying) {
            return end(end($this->__modifyColumns)[$tableKey]);
        }

        // If this is in renaming process return the column that are renaming
        if ($this->__isRenaming) {
            return end(end($this->__renameColumns)[$tableKey]);
        }

        return current($this->__columns[$tableKey]);
    }

    /**
     * Get key of current table pointer.
     * @return string - Table key.
     */
    private function __getTableKey()
    {
        $version = $this->__getVersionKey();
        if (empty($version) || empty($this->__tables[$version])) {
            return;
        }

        return VSArray::current($this->__tables[$version]);
    }

    /**
     * Get version key.
     * @return VSVersion
     */
    private function __getVersionKey()
    {
        if (empty($this->__versions)) {
            return null;
        }

        return VSArray::current($this->__versions)->string();
    }

    /**
     * Add update queries.
     * @param  string $tableName - Table to update.
     * @param  array  $values    - Combined field => value.
     * @param  array  $conditions - Combined field => value.
     * @return self
     */
    public function update($tableName, $values = array(), $conditions = array())
    {
        $versionKey = $this->__getVersionKey();

        $sets = array();
        foreach ($values as $field => $value) {
            $sets[$tableName . '_' . $field] = $value;
        }

        $where = array();
        foreach ($conditions as $field => $value) {
            $where[$tableName . '_' . $field] = $value;
        }

        $this->__updates[$versionKey][$tableName][] = array('set' => $sets, 'where' => $where);
        return $this;
    }

    /**
     * Copy data from table to another table.
     * @param  string $source      - Table name to copy data from it.
     * @param  string $destination - Destination table.
     * @return VSInstallerData
     */
    public function copyTable($source = '', $destination = '', $ignoreColumns = array())
    {
        $versionKey                                    = $this->__getVersionKey();
        $this->__copyTables[$versionKey][$destination] = array(
            'source'         => $source,
            'ignore_columns' => $ignoreColumns,
        );

        return $this;
    }

    /**
     * Adding table to drop.
     * @param  string $tableName - Name of table.
     */
    public function dropTable($tableName)
    {
        if (empty($tableName)) {
            throw new VSException(__METHOD__ . ' - Table name cannot be null');
        }

        $version = $this->__getVersionKey();

        if (empty($version)) {
            throw new VSException(__METHOD__ . ' - Version must be declared before dropping table');
        }

        $this->__dropTables[$version][] = $tableName;

        if (VSArray::count($this->__dropTables[$version]) > 1) {
            next($this->__dropTables[$version]);
        }

        return $this;
    }

    /**
     * Adding table to version.
     * @param  string $tableName - Name of table.
     */
    public function addTable($tableName)
    {
        if (empty($tableName)) {
            throw new VSException(__METHOD__ . ' - Table name cannot be null');
        }

        $version = $this->__getVersionKey();

        if (empty($version)) {
            throw new VSException(__METHOD__ . ' - Version must be declared before adding table');
        }

        $this->__tables[$version][] = $tableName;

        if (VSArray::count($this->__tables[$version]) > 1) {
            next($this->__tables[$version]);
        }

        return $this;
    }

    /**
     * Creating version branch
     * @param  string $version - Version with format x.x
     */
    public function addVersion($version)
    {
        $this->__versions[] = VSVersion::create($version);

        if (VSArray::count($this->__versions) > 1) {
            VSArray::next($this->__versions);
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
