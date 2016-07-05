<?php
/**
 * Class VSSettingGroup
 */

class VSSettingGroup extends VSModelBackend
{
    protected $_tableName      = TABLE_PREFIX . 'setting_groups';
    protected $_primaryKey     = 'setting_groups_id';
    protected $_fieldPrefix    = 'setting_groups_';
    private static $__settings = array();
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (self::$__instance === null) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        $this->_entity = clone VSEntity::getInstance()->load($this, 'VSSettingGroupEntity');
    }

    public function findById($id)
    {
        return $this->find($id);
    }

    public function getByParentId($id, $fieldsOptimize = 1)
    {
        $arrSelect = array();
        if ($fieldsOptimize) {
            $arrSelect = array(
                $this->_primaryKey,
                $this->_fieldPrefix . 'name',
            );
        }

        return $this->get(
            $arrSelect,
            array($this->_fieldPrefix . 'parent_id' => $id)
        );
    }

    public function getByKey($key)
    {
        $result = $this->first(array(), array($this->_fieldPrefix . 'key' => $key));

        if (!empty($result[$this->_primaryKey])) {
            return clone $this->_entity->init($result);
        }

        return false;
    }

    public function checkKeyExist($key)
    {
        return $this->first(
            array($this->_primaryKey),
            array($this->_fieldPrefix . 'key' => $key)
        );
    }

    public function getTree($fieldsOptimize = 1)
    {
        $arrSelect = array();
        if ($fieldsOptimize) {
            $arrSelect = array(
                'setting_groups_id',
                'setting_groups_parent_id',
                'setting_groups_key',
                'setting_groups_name',
            );
        }

        $listAllGroups = $this->get($arrSelect, array(), 'ORDER BY setting_groups_key');

        $treeGroups = array();
        foreach ($listAllGroups as $k => $v) {
            if (!$v['setting_groups_parent_id']) {
                $v['list_groups_lv2']                = array();
                $treeGroups[$v['setting_groups_id']] = $v;
            }
        }
        foreach ($listAllGroups as $k => $v) {
            // If group is level 2
            if ($v['setting_groups_parent_id'] && isset($treeGroups[$v['setting_groups_parent_id']])) {
                $treeGroups[$v['setting_groups_parent_id']]['list_groups_lv2'][] = $v;
            }
        }
        // ddd($treeGroups);
        return $treeGroups;
    }

    public function insertData($data = array())
    {
        if (empty($data)) {
            return false;
        }

        return $this->insert($data);
    }

    public function updateDataById($id, $data = array())
    {
        if (empty($data)) {
            return false;
        }

        return $this->update(
            $data,
            array(
                $this->_primaryKey => $id,
            )
        );
    }

    public function deleteById($id)
    {
        if (empty($id)) {
            return false;
        }

        return $this->delete($id);
    }
}
