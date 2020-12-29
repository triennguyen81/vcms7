<?php
/**
 * Class VSModel
 * This is model library class in MVC. By VCMS convention, Model interact with
 * database and must return the instance of VSEntity, raw data does not allowed.
 * @category Library
 * @package Model
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.3
 * @since VCMS 7.0, Model 1.0
 */
class VSModel
{
    private static $__instance = null;
    /**
     * Database object instance
     * @var object
     */
    private $__db;

    /**
     * Name of table that this model connect data.
     * @var string
     */
    protected $_tableName = '';

    /**
     * Table field prefix.
     * @var string
     */
    protected $_fieldPrefix = '';

    /**
     * Primary key field of schema.
     * @var string
     */
    protected $_primaryKey = '';

    public $virtualFilter = true;
    protected $_variables;
    protected static $loadPath = '';

    /**
     * Entity object connected with database schema
     * @var VSEntity
     */
    protected $_entity;

    /**
     * List of VSEntity object
     * @var array
     */
    protected $_items = [];

    /**
     * Paging elements of data set
     * @var array
     */
    protected $_paging = [];

    /**
     * Total rows by paging.
     * @var integer
     */
    protected $_totalRows = 0;

    /**
     * Flag to auto process multiple parents.
     * @var boolean
     */
    protected $_useCategory = false;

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
                $this->lang = VSLanguage::currentApp();
            }
            return $this->lang;
        }
    }

    /**
     * Check if the data has a field.
     * @param  string  $fieldName - Field name to check.
     * @return boolean
     */
    public function hasField($fieldName) {
        return $this->_entity->hasField($fieldName);
    }

    /**
     * Get field prefix for tag module to get object.
     * @return string
     */
    public function getFieldPrefix()
    {
        return $this->_fieldPrefix;
    }
    /**
     * Get primary key property
     * @return string
     */
    public function getPrimaryKey()
    {
        return $this->_primaryKey;
    }

    /**
     * Setting no commit property to true.
     */
    public function setNoCommit()
    {
        VSAlert::setInfo('Please remove its in your method and better use transaction in Controller.');
        VSException::deprecated(__METHOD__ . ' - This method is deprecated from VCMS 7.5.');
    }

    /**
     * Check if entity of this model has multiple parents
     * @return boolean.
     */
    public function useCategory()
    {
        return $this->_useCategory;
    }

    /**
     * Get total rows by paging.
     * @return integer
     */
    public function getTotalRows()
    {
        return $this->_totalRows;
    }

    /**
     * Set the paging elements.
     * @param  array $paging
     */
    public function setPaging($paging = [])
    {
        $this->_paging = $paging;
    }

    /**
     * Get paging elements property
     * @return array
     */
    public function getPaging()
    {
        return $this->_paging;
    }

    /**
     * Build sort query by parameters.
     * @param  array  $sort with structure (field => type: ASC|DESC)
     * @return string       - MySQL order query.
     */
    protected function _buildSortQuery($sort = [], $tableAlias = ''):string
    {
        $arrayOrder = [];
        foreach ($sort as $key => $order) {
            if($key == 'function') {
                $arrayOrder[] = $order;
                continue;
            }

            if (is_numeric($key) || !$this->_entity->hasField($key)) {
                continue;
            }
            
            $arrayOrder[] = $tableAlias . $this->_fieldPrefix . $key . ' ' . $order;
        }

        if (empty($arrayOrder)) {
            return '';
        }

        $sql = 'ORDER BY '.VSString::implode(', ', $arrayOrder);
        
        return $sql;
    }

    /**
     * GetInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct($db = null)
    {
        $this->__db = $db;
    }

    /**
     * get items by lits id
     * @param  array   $ids      array of item id
     * @param  integer $pageSize number of records in each page, if this value equal zero then return all item (not paging)
     * @return array             array of item entity
     */
    public function getByIds($ids = [], $pageSize = 0)
    {
        $ids = VSArray::removeNull($ids);
        if (empty($ids)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE ' . $this->_primaryKey . ' IN (' . implode(',', $ids) . ')';

        if (empty($pageSize)) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $pageSize, true);
        }

        $items = $this->parseEntities($data);

        return $items;
    }

    /**
     * Empty list of caching items.
     */
    public function floodItems()
    {
        $this->_items = [];
    }
    /**
     * Get all items stored in caching array.
     * @return array - List of VSEntity.
     */
    public function getItems()
    {
        return $this->_items;
    }

    /**
     * Get an item with its primary key.
     * @param  integer $itemId
     * @param boolean $reload reload item (updated from db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $itemId = intval($itemId);

        if (false === $reload && isset($this->_items[$itemId])) {
            return $this->_items[$itemId];
        }
        // Make sure parseEntity won't ignore new data
        unset($this->_items[$itemId]);
        
        $data = $this->first([], [ $this->_primaryKey => $itemId ]);
        if (empty($data)) {
            $key     = $this->_entity->getModuleName() . '_item_not_exist';
            $message = 'Không tìm thấy đối tượng ' . $this->_entity->getModuleName() . ' với id được cung cấp';
            throw new VSException($message, $key);
        }

        $item = $this->parseEntity($data);

        if ($this->_useCategory) {
            $modelCategory = VSModel::load('Category');
            $categories    = $modelCategory->getByItem($item);
            $item->addParents($categories);
        }

        $this->_items[$item->getId()] = $item;

        return $item;
    }

    /**
     * Parse an entity to array of data.
     * @param  VSEntity $entity
     * @return array
     */
    public function parseData($entity = null)
    {
        VSException::deprecated(__METHOD__, 'VSEntity::toArray');
    }

    /**
     * Same as self::parseEntity but no need field prefix.
     * This method usually use for parse post data from VSController.
     * The purpose to create this function to hide the field prefix outside of Model and Entity.
     * @param  array  $data
     * @return VSEntity
     * @see self::parseEntity for more information.
     */
    public function parseInput($data = [], $item = null):VSEntity
    {
        if ($item instanceof VSEntity) {
            $data = VSArray::merge($item->toArray(), $data);
        }

        $parsedItem = $this->parseEntity($data, $this->_fieldPrefix);

        return $parsedItem;
    }

    /**
     * Convert raw data to entity.
     * @param  array  $data
     * @return VSEntity
     */
    public function parseEntity($data = [], $fieldPrefix = '')
    {
        // Loading cache entity first
        if (isset($data[$this->_fieldPrefix . 'id']) && isset($this->_items[$data[$this->_fieldPrefix . 'id']])) {
            $item = $this->_items[$data[$this->_fieldPrefix . 'id']];
        } else {
            // Reset entity
            $item                         = clone $this->_entity->init($data, $fieldPrefix);
            if(!empty($itemId = $data[$this->_fieldPrefix.'id'])) $item->setId($itemId);

            $this->_items[$item->getId()] = $item;

        }

        if ($this->_useCategory) {
            $modelCategory = VSModel::load('Category');
            $item->addParents($modelCategory->getByItem($item));
        }

        return $item;
    }

    /**
     * Parse dataset to entities.
     * @param  array  $data - List of dataset.
     * @return array       - List of VSEntity
     */
    public function parseEntities($data = [])
    {
        if (empty($data)) {
            return [];
        }

        $objects = [];
        foreach ($data as $row) {
            $entity = $this->parseEntity($row);
            $objects[$entity->getId()] = $entity;
        }

        return $objects;
    }

    /**
     * Getting columns information of a table.
     * @return string
     */
    public function getColumns($tableName = '')
    {
        if(empty($tableName)) $tableName = $this->_tableName;

        return $this->__db->getColumns($tableName);
    }

    /**
     * Get table name.
     * @return string
     */
    public function getTableName()
    {
        $trace     = debug_backtrace();
        $className = $trace[1]['class'];
        if (false === strpos($className, ENTITY)
            && false === strpos($className, MODEL)) {
            throw new VSException(__METHOD__ . ' - Only allowed to call from Model and Entity');
        }

        return $this->_tableName;
    }

    /**
     * Start transaction.
     * This become public method since VCMS 7.5.
     */
    public function start()
    {
        $this->__db->start();
    }

    /**
     * Commit the transaction.
     * This become public method since VCMS 7.5.
     */
    public function end()
    {
        $this->__db->end();
    }

    /**
     * Start PDO Rollback.
     * This become public method since VCMS 7.5.
     */
    public function back()
    {
        $this->__db->back();
    }

    /**
     * All method
     * @param  string $_tableName
     * @return array
     */
    protected function all()
    {
        return $this->__db->all($this->_tableName);
    }

    /**
     * Get dataset by cumstom SQL with specified page.
     * @param  string $sql          - SQL statement to get data.
     * @param  boolean $paging      - Make query pagination.
     * @param  integer $pageSize    - Number of records in each page.
     * @return array                - List of records data.
     */
    protected function getPagingByCustomSQL($sql = '', $pageSize = null, $paging = false)
    {
        if (empty($pageSize)) {
            $pageSize = VSSetting::s('global_default_pagesize', 15);
        }

        if (false === $paging) {
            $startRow = 0;
        } else {
            $currentPage = intval(VSRequest::get('page'));
            if ($currentPage < 1) {
                $currentPage = 1;
            }

            $startRow = ($currentPage - 1) * $pageSize;

            $select = VSString::removeFirst(VSString::getFirst($sql, 'FROM '), ' ');
            $altSql = VSString::replace($sql, $select, 'COUNT(*) as numrows ');
            $altSql = VSString::removeLast($altSql, ' ORDER BY');

            $result = $this->query($altSql);
            if (count($result) > 1) {
                $this->_totalRows = count($result);
            } else {
                $this->_totalRows = current($result)['numrows'];
            }

            if ($startRow > $this->_totalRows) {
                $startRow = $this->_totalRows - $pageSize;
            }

            if ($startRow < 0) {
                $startRow = 0;
            }
        }

        $sql .= ' LIMIT ' . $startRow . ',' . $pageSize;
        if ($paging === true) {
            $this->_paging = VSPaging::build($this->_totalRows, $pageSize);
        }

        return $this->query($sql);
    }

    /**
     * Get paging dataset
     * @param $elms (array) - element array with keys: pagesize,columns, where, order
     * @return dataset (array) - same as VSModel::get() data type.
     */
    public function getPagingData($elms = [])
    {
        $pageSize = empty($elms['pagesize']) ? null : intval($elms['pagesize']);
        if (empty($pageSize)) {
            $pageSize = intval(VSSetting::s('global_default_pagesize', 15));
        }

        $currentPage = intval(VSRequest::get('page'));
        if ($currentPage < 1) {
            $currentPage = 1;
        }

        $startRow = ($currentPage - 1) * $pageSize;

        $columns = empty($elms['columns']) ? [] : $elms['columns'];
        $where   = empty($elms['where']) ? [] : $elms['where'];
        $order   = empty($elms['order']) ? '' : 'ORDER BY ' . $elms['order'];

        $whereSQL  = '';
        $customSQL = false;
        $count     = 1;
        foreach ($where as $field => $value) {
            if (strstr(trim($field, ' '), ' ')) {
                $f = explode(' ', $field);
                if (count($f) < 3) {
                    $whereSQL .= '`' . $f[0] . '`' . $f[1];
                } else {
                    $whereSQL .= ' ' . $f[0] . ' `' . $f[1] . '`' . $f[2];
                }
                $customSQL = true;
            } else {
                if ($count > 1) {
                    $whereSQL .= ' AND ';
                }
                $whereSQL .= '`' . $field . '`=';
            }

            $whereSQL .= is_numeric($value) ? $value : $this->doQuote($value);
            $count++;
        }

        // Virtual data filter
        if ($this->virtualFilter == true && $this->_entity->hasField('virtual') && !empty(VSRequest::vs(0))) {
            // Adding for conditions
            if ($customSQL) {
                $where['AND ' . $this->_fieldPrefix . 'virtual ='] = VSRequest::vs(0);
            } else {
                $where[$this->_fieldPrefix . 'virtual'] = VSRequest::vs(0);
            }
            // For counting
            if ($count > 1) {
                $whereSQL .= ' AND `' . $this->_fieldPrefix . 'virtual`=' . $this->doQuote(VSRequest::vs(0));
            } else {
                $whereSQL .= '`' . $this->_fieldPrefix . 'virtual`=' . $this->doQuote(VSRequest::vs(0));
            }
        }

        $table            = empty($elms['table']) ? null : $elms['table'];
        $this->_totalRows = $this->count($whereSQL, $table);

        if ($startRow > $this->_totalRows) {
            $startRow = $this->_totalRows - $pageSize;
        }

        if ($startRow < 0) {
            $startRow = 0;
        }

        $sql = $order . ' LIMIT ' . $startRow . ',' . $pageSize;

        $paging = true;
        if (isset($elms['paging'])) {
            $paging = $elms['paging'];
        }

        if ($paging === true) {
            $this->_paging = VSPaging::build($this->_totalRows, $pageSize);
        }

        $result = $this->get($columns, $where, $sql, $table);

        return $result;
    }

    /**
     * Get method
     * @param  array  $columns
     * @param  array  $where
     * @param  string $sql
     * @param  string $tableName
     * @return array
     */
    protected function get($columns = [], $where = [], $sql = '', $tableName = '')
    {
        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->get($tableName, $columns, $where, $sql);
    }

    /**
     * Get list items with list files integrated in entity item
     * @return array array entity item object
     * @author asmking <nguyen.nd@vietsol.net>
     */
    public function getWithFile()
    {
        $list          = $this->get([], [], 'ORDER BY file_types_order');
        $modleFile     = VSFile::getInstance();
        $modelFileData = $this->load($modleFile, 'VSFileDataModel');
        $data          = [];

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        $listType = $modelFileData->getDataByItemIds(get_class($this), array_keys($data));

        foreach ($data as $k => $v) {
            if (isset($listType[$k])) {
                $data[$k]->listFiles = $listType[$k];
            }
        }

        return $data;
    }

    /**
     * Get Last Insert id by Insert query
     * @param  string $_primaryKey
     * @return integer
     */
    protected function getLastRowId()
    {
        return $this->__db->getLastRowId($this->_tableName, $this->_primaryKey);
    }

    /**
     * Get Last Insert id by Insert query
     * @return integer
     */
    protected function getLastInsertId()
    {
        return $this->__db->getLastInsertId();
    }

    /**
     * Get all last insert id by insert batch query
     * @return array
     */
    protected function getAllLastInsertId()
    {
        return $this->__db->getAllLastInsertId();
    }

    /**
     * Get first record order by descending id.
     * @param  array  $columns
     * @param  array  $where
     * @param  string $tableName - Name of specified table.
     * @return array - Record data order by descending id.
     */
    protected function first($columns = [], $where = [], $tableName = '')
    {
        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->first($tableName, $this->_primaryKey, $columns, $where);
    }

    /**
     * Get the next record by current id.
     *
     * @param integer $currentId
     * @param array $columns
     * @param string $tableName
     * @return array
     */
    protected function next($currentId = 0, $columns = [], $tableName = '') {
        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->next($currentId, $tableName, $this->_primaryKey, $columns);
    }

    /**
     * Find method
     * @param  integer $id
     * @return array
     */
    public function find($id = 0)
    {
        $result = $this->__db->find($this->_tableName, $this->_primaryKey, $id);

        if (array_key_exists(0, $result)) {
            return $result[0];
        }

        return [];
    }

    /**
     * Min method
     * @param  string $field
     * @return array
     */
    protected function min($field)
    {
        return $this->__db->min($this->_tableName, $field);
    }

    /**
     * Max method
     * @param  string $field
     * @return array
     */
    protected function max($field, $where = [])
    {
        return $this->__db->max($this->_tableName, $field, $where);
    }

    /**
     * AVG method
     * @param  string $field
     * @return array
     */
    protected function avg($field)
    {
        return $this->__db->avg($this->_tableName, $field);
    }

    /**
     * Sum method
     * @param  string $field
     * @return array
     */
    protected function sum($field)
    {
        return $this->__db->sum($this->_tableName, $field);
    }

    /**
     * Count method
     * @param  string $where
     * @return array
     */
    protected function count($where = '', $tableName = '')
    {
        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->count($tableName, $where);
    }

    public function getCountAll()
    {
        return $this->count();
    }

    /**
     * Quote
     * @param  string $string
     * @return string
     */
    public function doQuote($string)
    {
        return $this->__db->doQuote($string);
    }

    /**
     * Show current queries.
     */
    protected function lineDebug() {
        $this->showQuery();
        exit();
    }

    /**
     * Show Query method
     * @return string
     */
    protected function showQuery()
    {
        return $this->__db->showQuery();
    }

    /**
     * Build SQL search string depend on configuration.
     * @param  array  $fields  - List of fields to search.
     * @param  mixed  $matches - String or array of keywords.
     * @param  boolean $begin   - Specify whether searching begin with or end with keyword. NULL will be both.
     * @return string
     */
    public function buildSearchString($fields = [], $matches = [], $begin = null)
    {
        $string = '';

        if (empty($fields) || empty($matches)) {
            return $string;
        }

        foreach($fields as $key => $field) {
            $fields[$key] = $this->_fieldPrefix.$field;
        }

        $moduleName = VSString::toLower(empty(VSRequest::vs(0)) ? 'admin' : VSRequest::vs(0));
        $searchType = VSSetting::s($moduleName . '_search_type', 0);

        switch ($searchType) {
            case VSDBSearchType::NORMAL:
                $string = $this->__db->buildNormalSearchString($fields, $matches, $begin);
                break;

            case VSDBSearchType::FT_BINARY:
                $string = $this->__db->buildBinaryFulltextSearchString($fields, $matches, $begin);
                break;

            case VSDBSearchType::FT_NATURAL:
            default:
                $string = $this->__db->buildNaturalFulltextSearchString($fields, $matches);
        }

        return $string;
    }

    /**
     * Search description.
     * @param  $keyword (string) - Must have at least 3 characters exclude space and special characters.
     * @param $columns (array) - Optional, if this parameter isn't passed, this method will search some default text field.
     * @param $extra (array) - Optional, extra sql conditions.
     * @author Nam Nguyen <nam.nv@vietsol.net>, edited with paging by BabyWolf (Tony Nguyen)
     */
    public function search($keyword, $columns = [], $extra = [])
    {
        if (empty($keyword) && empty($extra)) {
            throw new VSException('Không có điều kiện tìm kiếm nào', 'search_condition_empty');
        }

        // Prepare query for counting & search
        $searchSql = 'SELECT * FROM `' . $this->_tableName . '` WHERE ';
        $whereSql  = '';
        $type      = defined('VS_ADMIN') ? 'admin' : 'public';

        if (!empty($extra['setting_module'])) {
            $setting_module = $extra['setting_module'];
            unset($extra['setting_module']);
        } else {
            $setting_module = VSRequest::vs(0);
        }

        if (!empty($keyword)) {
            if (VSSetting::s("{$setting_module}_{$type}_search_clean_keyword", 1)) {
                $cleanKeyword = VSString::unicodeAlphaNumeric($keyword);
            } else {
                $cleanKeyword = $keyword;
            }

            $kwLimit = VSSetting::s("{$setting_module}_{$type}_search_keywork_limit", 3);
            $noSpace = str_replace(' ', '', $cleanKeyword);
            if (strlen($noSpace) < $kwLimit) {
                throw new VSException('Từ khoá tìm kiếm phải có ít nhất %d ký tự không bao gồm khoảng trắng và các ký tự đặc biệt', $setting_module . '_search_keyword_length_error', $kwLimit);
            }

            // If columns have been passed, build it
            if (!empty($columns)) {
                $columnString = VSDatabase::getColumnString($this->_fieldPrefix, $columns);
            } else {
                if ($this->_entity->hasField('title')) {
                    $columns[] = 'title';
                }

                if ($this->_entity->hasField('name')) {
                    $columns[] = 'name';
                }

                $columnString = VSDatabase::getColumnString($this->_fieldPrefix, $columns);
            }

            if (empty($columns)) {
                throw new VSException(__METHOD__ . ' - No specified field to search');
            }

            if (VSSetting::s("{$setting_module}_{$type}_search_use_natural_language_mode", 1)) {
                $whereSql = 'MATCH(' . $columnString . ') AGAINST(' . $this->doQuote($cleanKeyword) . ' IN NATURAL LANGUAGE MODE)';
            }

            if (!empty($extra['like_columns'])) {
                $likeColumns = $extra['like_columns'];
                unset($extra['like_columns']);
            }

            if (VSSetting::s("{$setting_module}_{$type}_search_use_like", 0) && VSArray::valid($likeColumns) && !empty($likeColumns)) {
                foreach ($likeColumns as $c) {
                    $orSql[] = '(' . $this->_fieldPrefix . $c . ' LIKE ' . $this->doQuote("%$cleanKeyword%") . ')';
                }

                if (!empty($whereSql)) {
                    $whereSql .= ' OR ';
                }

                $whereSql = '(' . $whereSql . VSString::implode(' OR ', $orSql) . ')';
            }
        }

        if (!empty($extra['pagesize'])) {
            $pageSize = intval($extra['pagesize']);
            unset($extra['pagesize']);
        } else {
            $pageSize = VSSetting::s('global_' . $type . '_default_pagesize', 15);
        }

        $paging = true;
        if (isset($extra['paging'])) {
            $paging = $extra['paging'];
            unset($extra['paging']);
        }

        $whereArr = [];
        if (!empty($extra)) {
            foreach ($extra as $field => $value) {
                if (empty($value)) {
                    continue;
                }

                if (is_array($value)) {
                    $whereArr[] = '`' . $this->_fieldPrefix . $field . '` IN (' . VSString::implode(',', $value, '\'%s\'') . ')';
                    continue;
                }

                if (!is_numeric($value)) {
                    $value = $this->doQuote($value);
                }

                if (strstr(trim($field, ' '), ' ')) {
                    $f = explode(' ', $field);

                    if (count($f) == 2) {
                        $whereArr[] = '`' . $this->_fieldPrefix . $f[0] . '` ' . $f[1] . ' ' . $value;
                    } else {
                        $whereArr[] = $f[0] . '(`' . $this->_fieldPrefix . $f[1] . '`) ' . $f[2] . ' ' . $value;
                    }
                } else {
                    $whereArr[] = '`' . $this->_fieldPrefix . $field . '` = ' . $value;
                }
            }
        }

        if (!empty($whereArr)) {
            if (!empty($whereSql)) {
                $whereSql .= ' AND ';
            }

            $whereSql .= VSString::implode(' AND ', $whereArr);
        }

        $searchSql .= $whereSql;
        $currentPage = intval(VSRequest::get('page'));
        if ($currentPage < 1) {
            $currentPage = 1;
        }

        $startRow = ($currentPage - 1) * $pageSize;
        // Counting results
        $this->_totalRows = $this->count($whereSql);
        // Reset naughty start row
        if ($startRow > $this->_totalRows) {
            $startRow = $this->_totalRows - $pageSize;
        }

        if ($startRow < 0) {
            $startRow = 0;
        }

        if ($paging) {
            // Setting start row and limit record set
            $searchSql .= ' LIMIT ' . $startRow . ',' . $pageSize;
            // Build paging
            $paging                = VSPaging::getInstance();
            $this->_paging = $paging->build($this->_totalRows, $pageSize);
        } elseif (!empty($pagesize)) {
            // Setting limit record set
            $searchSql .= ' LIMIT ' . $pageSize;
        }
        // ddd($searchSql);
        $results = $this->query($searchSql);
        $data    = $this->parseEntities($results);

        return $data;
    }

    /**
     * Query method
     * @param  string $sql
     * @param  array  $arrayBindWhere
     * @return array
     */
    protected function query($sql, $arrayBindWhere = [])
    {

        // Does not allow to query to get schema info
        $sql = str_replace('information_schema.', '', $sql);

        // Block temporary because process sql delete, update in public
        /*if (!defined('VS_ADMIN')) {
        $select = VSString::getFirst($sql, ' ');
        if ($select !== 'SELECT') {
        throw new VSException(__METHOD__ . ' - Query restricted');
        }
        }*/

        return $this->__db->query($sql, $arrayBindWhere);
    }

    public static function parse($className = '', $forceBackend = false)
    {
        $moduleName = VSModule::parse($className);
        $modulePath = VSModule::getPath($className);
        // If this called by public application
        if (defined('VS_VCMS') && false === $forceBackend) {
            // Priority to public model if it exist
            $publicModelName = VS . $moduleName . FRONTEND . MODEL;
            $publicModelFile = $publicModelName . PHP_EXT;
            if (file_exists($modulePath . $publicModelFile)) {
                return $publicModelName;
            }
        }

        return VS . $moduleName . MODEL;
    }

    /**
     * Getting path to model by a specified class name.
     * @param $className (string) - class name to identify model path.
     * @return string - path to model (include file).
     */
    public static function getModelPath($className = '', $forceBackend = false)
    {
        $modulePath = VSModule::getPath($className);
        if ($modulePath === false) {
            return false;
        }

        return $modulePath . self::parse($className, $forceBackend) . PHP_EXT;
    }

    /**
     * Parse the custom model name.
     * @param  string $className   - Class name to parse.
     * @param  string $callerClass - Caller class to parse.
     * @return string              - Name of custom class after parsed.
     */
    private static function __parseCustom($className = '', $callerClass = '')
    {
        $moduleName      = VSModule::parse($callerClass);
        $parsedClassName = VSModule::parse($className);
        $customName      = VSString::replace($parsedClassName, $moduleName);

        if (VSModule::checkInstall($moduleName)) {
            $customClass = VS . $moduleName . $customName;
        } elseif (VSModule::checkInstall($parsedClassName)) {
            $customClass = VS . $customName;
        } else {
            $splitedNames = preg_split('/(?=[A-Z])/', $moduleName);
            $customClass  = VS . $splitedNames[1] . $customName;
        }

        if (VSString::has($callerClass, FRONTEND)
            && VSString::has($className, MODEL) === false) {
            $customClass .= FRONTEND;
        }

        if (VSString::has($callerClass, MODEL)) {
            $customClass .= MODEL;
        }

        return $customClass;
    }

    /**
     * Load VCMS Model.
     * @param mixed $argument String or object to identify model to load.
     * @param string $className Extend model want to load.
     * @param string $functionName function want to call after loading Model.
     * @return object return model object loaded
     */
    public static function load($argument, $className = '', $forceBackend = false)
    {
        // Argument must be pass to this method
        if (empty($argument)) {
            throw new Exception(__METHOD__ . ' - Could not identify object for loading Model');
        }

        // Argument must be string or object
        if (!is_string($argument) && !is_object($argument)) {
            throw new Exception(__METHOD__ . ' - Argument to load module must be called object or string of model name to identify module path');
        }

        // First identify model path
        $modelPath = '';
        $loadClass = '';
        // Loading extend model
        if (!empty($className)) {
            $callerClass = '';
            if (is_object($argument)) {
                $callerClass = get_class($argument);
            } else {
                $callerClass = VS . $argument . MODEL;
            }

            $subPath = '';
            if ($subPath = VSString::has($className, '/', true)) {
                $subPath .= '/';
                $needle = '/';
                if (VSString::length($subPath) != VSString::length($className)) {
                    $needle = $subPath;
                }

                $className = VSString::replace($className, $needle);
            }

            $className = self::__parseCustom($className, $callerClass);
            $path      = VSDir::getClassPath($callerClass);
            $modelPath = $path . DS . $subPath . $className . PHP_EXT;
            if (!VSFile::exists($modelPath)) {
                $modelPath = VSString::replace($modelPath, FRONTEND . MODEL, MODEL);
                $className = VSString::replace($className, FRONTEND . MODEL, MODEL);
            }

            $loadClass = $className;
        } else {
            // Load main model
            if (is_string($argument)) {
                $modelPath = self::getModelPath($argument, $forceBackend);
                $loadClass = self::parse($argument, $forceBackend);
            } else {
                $callerClass = get_class($argument);
                // Adding to call real modal
                if (strpos($callerClass, 'Virtual') === false) {
                    $callerClass = str_replace('Virtual', '', $callerClass);
                }

                $loadClass = self::parse($callerClass);
                $modelPath = self::getModelPath($loadClass);
            }
        }

        if (!file_exists($modelPath)) {
            throw new VSException(__METHOD__ . ' - Could not locate model file: ' . $modelPath);
        }

        $model = VSLoad::getInstance()->load($loadClass, $modelPath);

        return $model;
    }
}
