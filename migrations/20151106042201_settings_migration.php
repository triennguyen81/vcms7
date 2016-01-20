<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class SettingsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_settings', array('id' => false, 'primary_key' => 'settings_id'));
        $tables->addColumn('settings_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('settings_setting_groups_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Setting Groups Id'))
            ->addColumn('settings_module_class', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Tên module'))
            ->addColumn('settings_field_type', 'string', array('limit' => 10, 'default' => 'text', 'comment' => 'Loại field (text | yesno | textarea)'))
            ->addColumn('settings_type', 'integer', array('limit' => MysqlAdapter::INT_TINY, 'default' => 1, 'comment' => 'Loại settings (0: admin | 1:both | 2: public)'))
            ->addColumn('settings_key', 'string', array('limit' => 64, 'comment' => 'Tên settings'))
            ->addColumn('settings_value', 'text', array('null' => true, 'comment' => 'Giá trị settings'))
            ->addColumn('settings_description', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Mô tả settings'))
            ->addColumn('settings_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('settings_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('settings_module_class', 'settings_field_type', 'settings_type', 'settings_key'), array('unique' => true))
            ->addForeignKey('settings_setting_groups_id', 'vcms_setting_groups', 'setting_groups_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
    }
}
