<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class MenusMigration extends AbstractMigration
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
        $tables = $this->table('vcms_menus', array('id' => false, 'primary_key' => 'menus_id'));
        $tables->addColumn('menus_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('menus_parent_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id cha'))
            ->addColumn('menus_left', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Menu trái'))
            ->addColumn('menus_right', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Menu phải'))
            ->addColumn('menus_key', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Khóa menus'))
            ->addColumn('menus_object_type', 'string', array('limit' => 32, 'null' => true, 'comment' => 'Loại đối tượng'))
            ->addColumn('menus_item_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'null' => false, 'comment' => 'Item Id'))
            ->addColumn('menus_display_level', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'null' => false, 'comment' => 'Display level'))
            ->addColumn('menus_title', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Tiêu đề menus'))
            ->addColumn('menus_url', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Link menus'))
            ->addColumn('menus_target', 'integer', array('limit' => MysqlAdapter::INT_TINY, 'null' => false, 'comment' => 'Cách mở (1: New | 2: Same)'))
            ->addColumn('menus_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng menus (Bật | Tắt)'))
            ->addColumn('menus_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('menus_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('menus_parent_id', 'menus_left', 'menus_right', 'menus_key'))
            ->save();
    }
}
