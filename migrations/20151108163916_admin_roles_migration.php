<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class AdminRolesMigration extends AbstractMigration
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
        $tables = $this->table('vcms_admin_roles', array('id' => false, 'primary_key' => 'admin_roles_id'));
        $tables->addColumn('admin_roles_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('admin_roles_admin_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id admin'))
            ->addColumn('admin_roles_roles_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id roles'))
            ->addColumn('admin_roles_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('admin_roles_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addForeignKey('admin_roles_admin_id', 'vcms_admin', 'admin_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->addForeignKey('admin_roles_roles_id', 'vcms_roles', 'roles_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->addIndex(array('admin_roles_admin_id', 'admin_roles_roles_id'), array('unique' => true))
            ->save();
    }
}
