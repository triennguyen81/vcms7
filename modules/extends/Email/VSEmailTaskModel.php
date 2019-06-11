<?php
/**
 * Class VSEmailTaskModel
 */

require_once __DIR__ . DS . 'VSEmailTaskStatus' . PHP_EXT;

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

        $list = $this->getPagingData($elements);

        return $this->parseEntities($list);
    }

    /**
     * Overload getItem of VSModel
     * @param  integer $itemId
     * @param  boolean $reload reload item (updated from db) or get it from cache
     * @return object  return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $item = parent::getItem($itemId, $reload);

        $groupModel = VSModel::load($this, 'Group');
        $groupModel->loadForTasks([$item->getId() => $item]);

        return $item;
    }

    public function getDo()
    {
        $arrBinds = [VSEmailTaskStatus::WAITING, VSEmailTaskStatus::PAUSING, VSEmailTaskStatus::DONE];

        $sql = 'SELECT * FROM ' . $this->_tableName . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'status NOT IN (?,?,?) ' .
        'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT 0,1';

        $list = $this->query($sql, $arrBinds);

        if (empty($list)) {
            return false;
        }

        return $this->parseEntity(VSArray::current($list));
    }

    public function updateSendSuccess($id = 0, $value = '')
    {
        if (empty($id) || empty($value)) {
            return;
        }

        $id = intval($id);

        $this->updateField($id, 'send_success', $value);
    }

    public function updateSendFail($id = 0, $value = '')
    {
        if (empty($id)) {
            return;
        }

        $id    = intval($id);
        $value = empty($value) ? '' : $value;

        $this->updateField($id, 'send_fail', $value);
    }

    public static function encodeEmails($list = [])
    {
        if (VSArray::valid($list)) {
            if (empty($list)) {
                return '';
            }

            return VSJson::encode($list);
        }
    }

    public static function decodeEmails($str = '')
    {
        if (VSString::valid($str)) {
            if (empty($str)) {
                return [];
            }

            return VSJson::decode($str);
        }
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     */
    public function add($data = [])
    {
        $taskId = parent::add($data);

        if (!empty($data['email_groups']) && VSArray::valid($data['email_groups'])) {
            $groupModel = VSModel::load($this, 'Group');
            $groupModel->addTasksGroups($taskId, $data['email_groups']);
        }

        return $taskId;
    }

    /**
     * Overwite edit method of parent.
     * @param  integer $itemId - Item id to edit.
     * @param  array   $data   - Data to update.
     * @return boolean
     */
    public function edit($itemId = 0, $data = [])
    {
        $task = parent::edit($itemId, $data);

        if (!isset($data['email_groups'])) {
            $data['email_groups'] = [];
        }

        $groupModel = VSModel::load($this, 'Group');
        $groupModel->addTasksGroups($task->getId(), $data['email_groups']);

        return $task;
    }
}
