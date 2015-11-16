<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class RolesMigration extends AbstractMigration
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
        $tables = $this->table('vcms_roles', array('id' => false, 'primary_key' => 'roles_id'));
        $tables->addColumn('roles_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('roles_title', 'string', array('limit' => 64, 'null' => false, 'comment' => 'Tên roles'))
            ->addColumn('roles_description', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Mô tả roles'))
            ->addColumn('roles_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng roles (Bật | Tắt)'))
            ->addColumn('roles_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('roles_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('roles_title'), array('unique' => true))
            ->save();
    }
}
