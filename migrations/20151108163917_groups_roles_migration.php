<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class GroupsRolesMigration extends AbstractMigration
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
        $tables = $this->table('vcms_groups_roles', array('id' => false, 'primary_key' => 'groups_roles_id'));
        $tables->addColumn('groups_roles_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('groups_roles_groups_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id groups'))
            ->addColumn('groups_roles_roles_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id roles'))
            ->addColumn('groups_roles_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('groups_roles_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addForeignKey('groups_roles_groups_id', 'vcms_groups', 'groups_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->addForeignKey('groups_roles_roles_id', 'vcms_roles', 'roles_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->addIndex(array('groups_roles_groups_id', 'groups_roles_roles_id'), array('unique' => true))
            ->save();
    }
}
