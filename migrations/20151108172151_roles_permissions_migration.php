<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class RolesPermissionsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_roles_permissions', array('id' => false, 'primary_key' => 'roles_permissions_id'));
        $tables->addColumn('roles_permissions_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('roles_permissions_roles_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id Role'))
            ->addColumn('roles_permissions_permissions_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id Permission'))
            ->addColumn('roles_permissions_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('roles_permissions_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addForeignKey('roles_permissions_roles_id', 'vcms_roles', 'roles_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->addForeignKey('roles_permissions_permissions_id', 'vcms_permissions', 'permissions_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->addIndex(array('roles_permissions_roles_id', 'roles_permissions_permissions_id'), array('unique' => true))
            ->save();
    }
}
