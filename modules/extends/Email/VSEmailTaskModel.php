<?php
/**
 * Class VSEmailTaskModel
 */

class VSEmailTaskModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'email_tasks';
    protected $_primaryKey  = 'email_tasks_id';
    protected $_fieldPrefix = 'email_tasks_';

    protected $_tableData  = TABLE_PREFIX . 'email_task_data';
    protected $_dataPrefix = 'email_task_data_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get all email tasks in table
     * @param boolean $getDisabled just get any task with status=1 if false, otherwise get all
     * @param int     $limit       limit of result
     * @return array array object email task entity
     */
    public function getAll($getDisabled = true, $limit = 0)
    {
        $elements = ['order' => $this->_primaryKey . ' DESC'];

        if (!empty($limit)) {
            $elements['pagesize'] = $limit;
        }

        if (!$getDisabled) {
            $elements['where'][$this->_fieldPrefix . 'status'] = 1;
        }

        $list = $this->getPaging($elements);

        return $this->parseEntites($list);
    }

    public function addData($taskId, $emails)
    {
        $taskId = intval($taskId);

        // Start building mass insert query
        $data = array(
            $this->_dataPrefix . 'task_id' => $taskId,
            $this->_dataPrefix . 'name'    => '',
            $this->_dataPrefix . 'email'   => '',
        );

        $arrValues = $arrBind = array();
        foreach ($emails as $e) {
            $data[$this->_dataPrefix . 'name']  = $e->getName();
            $data[$this->_dataPrefix . 'email'] = $e->getEmail();

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableData . '` ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')' .
        ' VALUES ' . VSString::implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Query insert email tasks data error.');
        }

        return true;
    }
}
