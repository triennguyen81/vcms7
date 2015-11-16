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
        $tables = $this->table('vcms_groups_roles', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('groups_roles_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('groups_roles_parent_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id cha'))
            ->addColumn('groups_roles_title', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên groups_roles'))
            ->addColumn('groups_roles_description', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Mô tả groups_roles'))
            ->addColumn('groups_roles_order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự groups_roles'))
            ->addColumn('groups_roles_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng groups_roles (Bật | Tắt)'))
            ->addColumn('groups_roles_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('groups_roles_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('groups_roles_title'), array('unique' => true))
            ->save();
    }
}
