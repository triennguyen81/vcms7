<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class WidgetItemsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_widget_items', array('id' => false, 'primary_key' => 'widget_items_id'));
        $tables->addColumn('widget_items_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('widget_items_widgets_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id widget'))
            ->addColumn('widget_items_module_class', 'string', array('limit' => 64, 'null' => false, 'comment' => 'Tên class module'))
            ->addColumn('widget_items_key', 'string', array('limit' => 64, 'null' => true, 'comment' => 'Khóa widget_items'))
            ->addColumn('widget_items_title', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Tiêu đề widget_items'))
            ->addColumn('widget_items_settings', 'text', array('null' => true, 'comment' => 'Cấu hình widget_items'))
            ->addColumn('widget_items_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('widget_items_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('widget_items_widgets_id', 'widget_items_module_class', 'widget_items_key', 'widget_items_title'))
            ->addForeignKey('widget_items_widgets_id', 'vcms_widgets', 'widgets_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
    }
}
