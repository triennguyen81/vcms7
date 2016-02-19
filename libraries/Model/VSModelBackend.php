<?php
/**
 * Class VSModelBackend
 */

class VSModelBackend extends VSModel
{
    private static $__instance = null;
    private $__db;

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
        if (!$this->__db) {
            $host       = VSConfig::getDatabase('host', 'backend');
            $database   = VSConfig::getDatabase('database', 'backend');
            $username   = VSConfig::getDatabase('username', 'backend');
            $password   = VSConfig::getDatabase('password', 'backend');
            $this->__db = VSDatabase::getInstance($host, $database, $username, $password);
        }

        parent::__construct($this->__db);
    }

    /**
     * Query method
     * @param  string $sql
     * @param  array  $arrayBindWhere
     * @return array
     */
    protected function query($sql, $arrayBindWhere = array())
    {
        $sql = str_replace('information_schema.', '', $sql);

        return $this->__db->query($sql, $arrayBindWhere);
    }

    /**
     * Insert method
     * @param  array $data
     * @return integer
     */
    protected function insert($data = array())
    {
        return $this->__db->insert($this->_tableName, $data);
    }

    /**
     * Update method
     * @param  array $data
     * @param  array  $where
     * @param  string $sql
     * @return integer
     */
    protected function update($data = array(), $where = array(), $sql = '')
    {
        return $this->__db->update($this->_tableName, $data, $where, $sql);
    }

    /**
     * Create method
     * @param  array  $data
     * @return integer
     */
    protected function create()
    {
        return $this->__db->create($this->_tableName, $this->_variables, $this->_primaryKey);
    }

    /**
     * Save method
     * @param  array   $data
     * @param  integer $id
     * @param  array   $where
     * @return integer
     */
    protected function save($id = 0)
    {
        return $this->__db->save($this->_tableName, $this->_variables, $this->_primaryKey, $id);
    }

    /**
     * Delete method
     * @param  integer $id
     * @return integer
     */
    protected function delete($id = 0)
    {
        return $this->__db->delete($this->_tableName, $this->_primaryKey, $id);
    }

    /**
     * Mass delete by condition method
     * @param  string $where
     * @return integer
     */
    protected function massDelete($where = array())
    {
        return $this->__db->massDelete($this->_tableName, $where);
    }

}
