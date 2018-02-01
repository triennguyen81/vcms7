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

        $list = $this->getPaging($elements);

        return $this->parseEntities($list);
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
}
