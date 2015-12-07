<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class SettingGroupsMigration extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-abstractmigration-class
     *
     * The following commands can be used in this method and Phinx will
     * automatically reverse them when rolling back:
     *
     *    createTable
     *    renameTable
     *    addColumn
     *    renameColumn
     *    addIndex
     *    addForeignKey
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change()
    {
        $tables = $this->table('vcms_setting_groups', array('id' => false, 'primary_key' => 'setting_groups_id'));
        $tables->addColumn('setting_groups_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('setting_groups_parent_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'null' => true, 'comment' => 'Id cha'))
            ->addColumn('setting_groups_key', 'string', array('limit' => 64, 'null' => false, 'comment' => 'Khóa setting_groups'))
            ->addColumn('setting_groups_name', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Tên setting_groups'))
            ->addColumn('setting_groups_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('setting_groups_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('setting_groups_key'), array('unique' => true))
            ->addIndex(array('setting_groups_parent_id'))
            ->save();
        $this->execute('INSERT INTO vcms_setting_groups (setting_groups_key,setting_groups_name) VALUES ("SITE","Site settings")');

    }
}
