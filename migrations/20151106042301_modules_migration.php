<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class ModulesMigration extends AbstractMigration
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
        $tables = $this->table('vcms_modules', array('id' => false, 'primary_key' => 'modules_id'));
        $tables->addColumn('modules_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('modules_class', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Tên Class modules'))
            ->addColumn('modules_parent_class', 'string', array('limit' => 32, 'null' => true, 'comment' => 'Modules cha'))
            ->addColumn('modules_is_admin', 'boolean', array('default' => 0, 'comment' => 'Xét modules Admin'))
            ->addColumn('modules_is_public', 'boolean', array('default' => 0, 'comment' => 'Xét modules Public'))
            ->addColumn('modules_version', 'string', array('limit' => 10, 'null' => false, 'comment' => 'Class modules'))
            ->addColumn('modules_status', 'boolean', array('default' => 1, 'comment' => 'Trạng thái modules (Bật | Tắt)'))
            ->addColumn('modules_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('modules_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('modules_class'), array('unique' => true))
            ->addIndex(array('modules_parent_class'))
            ->save();
    }
}
