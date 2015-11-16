<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class AdminMenusMigration extends AbstractMigration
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
        $tables = $this->table('vcms_admin_menus', array('id' => false, 'primary_key' => 'admin_menus_id'));
        $tables->addColumn('admin_menus_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('admin_menus_parent_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id cha'))
            ->addColumn('admin_menus_path', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên admin_menus'))
            ->addColumn('admin_menus_icon', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Icon admin_menus'))
            ->addColumn('admin_menus_order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự admin_menus'))
            ->addColumn('admin_menus_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng admin_menus (Bật | Tắt)'))
            ->addColumn('admin_menus_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('admin_menus_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('admin_menus_title'), array('unique' => true))
            ->save();
    }
}
