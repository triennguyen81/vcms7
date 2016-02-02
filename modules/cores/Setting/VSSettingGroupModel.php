<?php
/**
 * Class VSSettingGroupModel
 */

class VSSettingGroupModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'setting_groups';
    protected $_primaryKey = 'setting_groups_id';

    public function __construct()
    {
        parent::__construct();

        // $this->_entity = clone VSEntity::getInstance()->load($this, 'VSEntity');
    }

    public function insertGroup($data = array())
    {
        $groupData = $this->_entity->init($data);

        return $this->insert($groupData->getMappingData());
    }
}
